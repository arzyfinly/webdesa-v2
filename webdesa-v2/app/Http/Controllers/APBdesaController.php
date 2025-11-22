<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\APBdesaKategori;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use App\Models\APBdesa;
use App\Models\Period;
use DB;
use Illuminate\Support\Facades\Validator;

class APBdesaController extends Controller
{
    public function category()
    {
        $pageName = 'Data APBdesa Kategori';
       
        $smallPageName = 'List APBdesa Kategori';
        return view('pages.apbdes_categories.index',compact('pageName','smallPageName',));
    }

    public function items(){
      $periods = Period::orderBy('year', 'desc')->get();
        $pageName = 'Data APBdesa ';
        $categories = APBdesaKategori::all();
        $smallPageName = 'List APBdesa ';
        return view('pages.apbdesa.index',compact('pageName','smallPageName','categories','periods'));
    }

    public function incomeSummaries(){
        $pageName = 'Data APBdesa Ringkasan Pendapatan';
        $categories = APBdesaKategori::all();
        $periods = Period::all();

      $data = DB::table('periods as p')
            ->join('apbdes_items as i', 'p.id', '=', 'i.period_id')
            ->join('apbdesa_categories as c', 'i.category_id', '=', 'c.id')
            ->select(
                'p.id as period_id',
                'p.year',
                DB::raw('SUM(CASE WHEN c.type = "pendapatan" THEN CAST(i.realized_amount AS DECIMAL(15,2)) ELSE 0 END) as total_income'),
                DB::raw('SUM(CASE WHEN c.type = "belanja" THEN CAST(i.realized_amount AS DECIMAL(15,2)) ELSE 0 END) as total_expense'),
                DB::raw('
                    SUM(CASE WHEN c.type = "pendapatan" THEN CAST(i.realized_amount AS DECIMAL(15,2)) ELSE 0 END) -
                    SUM(CASE WHEN c.type = "belanja" THEN CAST(i.realized_amount AS DECIMAL(15,2)) ELSE 0 END) as saldo_akhir
                ')
            )
            ->groupBy('p.id', 'p.year')
            ->orderBy('p.year', 'desc')
            ->get();




        $smallPageName = 'List APBdesa Ringkasan Pendapatan';
        return view('pages.income_summaries.index',compact('pageName','smallPageName','categories','periods','data'));
    }

public function getDetails($periodId)
{
    // Ambil rincian berdasarkan period_id
    $details = DB::table('apbdes_items as i')
        ->join('apbdesa_categories as c', 'i.category_id', '=', 'c.id')
        ->select('i.name', 'i.realized_amount', 'c.type')
        ->where('i.period_id', '=', $periodId)
        ->get();

    // Kembalikan rincian sebagai JSON
    return response()->json($details);
}

    public function periodStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'year'             => 'required|unique:periods',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

         Period::create([
           'year' => $request->year,
        ]);
    }

    public function getApbdesCategory(Request $request)
    {
        $categories = APBdesaKategori::select(['id', 'name', 'type','order','created_at'])->get();

        try {
            return DataTables::of($categories)
                ->addIndexColumn()

                ->addColumn('created_at', function ($category) {
                    Carbon::setLocale('id');
                    return Carbon::parse($category->created_at)->translatedFormat('l, d F Y');
                })
                ->addColumn('action', function ($category) {
                    return '<button class="btn btn-sm btn-warning edit-inline" data-id="'.$category->id.'">✏</button>
                            <button class="btn btn-sm btn-danger delete-category" data-id="'.$category->id.'">🗑 </button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    

    public function getApbdesItems(Request $request)
    {
        $items = APBdesa::with(['periods','category'])->select(['id','period_id', 'category_id', 'name', 'planned_amount', 'realized_amount', 'created_at'])->get();

        try {
            return DataTables::of($items)
                ->addIndexColumn()

                // Format jumlah rencana jadi Rp
                ->editColumn('planned_amount', function ($item) {
                    return 'Rp ' . number_format($item->planned_amount, 0, ',', '.');
                })

                // Format jumlah realisasi jadi Rp
                ->editColumn('realized_amount', function ($item) {
                    return 'Rp ' . number_format($item->realized_amount, 0, ',', '.');
                })

                // Format tanggal
                ->editColumn('created_at', function ($item) {
                    Carbon::setLocale('id');
                    return Carbon::parse($item->created_at)->translatedFormat('l, d F Y');
                })

                // Tombol aksi
                ->addColumn('action', function ($item) {
                    return '<button class="btn btn-sm btn-warning edit-inline" data-id="' . $item->id . '">✏</button>
                            <button class="btn btn-sm btn-danger delete-item" data-id="' . $item->id . '">🗑</button>';
                })

                ->rawColumns(['action']) // agar tombol HTML tetap dirender
                ->make(true);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function categoryStore(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'  => 'required|string|max:255',
                'type'  => 'required',
                'order' => 'required|string|max:100',
            ], [
                'name.required'  => 'Nama Kategori harus di isi.',
                'type.required'  => 'Type harus di isi.',
                'order.required' => 'Order wajib diisi.'
            ]);

            $category = APBdesaKategori::create([
                'name'  => $validated['name'],
                'type'  => $validated['type'],
                'order' => $validated['order'],
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Kategori berhasil ditambahkan.',
                'data'    => $category
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    public function itemsStore(Request $request)
    {
        $request->merge([
            'planned_amount' => preg_replace('/[^\d]/', '', $request->planned_amount),
            'realized_amount' => preg_replace('/[^\d]/', '', $request->realized_amount),
        ]);

        $validator = Validator::make($request->all(), [
            'category_id'      => 'required|exists:apbdesa_categories,id',
            'name'             => 'required|string|max:255',
            'planned_amount'   => 'required|numeric',
            'realized_amount'  => 'required|numeric',
            'period_id'        => 'required|exists:periods,id',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }
    
        APBdesa::create([
            'category_id'     => $request->category_id,
            'period_id'     => $request->period_id,
            'name'            => $request->name,
            'planned_amount'  => $request->planned_amount,
            'realized_amount' => $request->realized_amount,
        ]);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil disimpan.'
        ]);
    }

    public function categoryDestroy($id)
    {
        $data = APBdesaKategori::findOrFail($id);
        if($data){
            $data->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil hapus.'
        ]);
        }
    }
}
