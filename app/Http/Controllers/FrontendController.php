<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuLandingPage;
use App\Models\Module;
use App\Models\DataPenduduk;
use App\Models\InformasiPublik;
use Illuminate\Support\Facades\View;
class FrontendController extends Controller
{

    public function showMenuPage(Request $request,$slug, $content_slug = null)
    {
        $menu = MenuLandingPage::where('slug', $slug)->where('active', 1)->firstOrFail();
        // dd(DataPenduduk::where('pendidikan','S1')->count());

        $newsList = Module::with('type')->whereHas('type', fn ($q) => $q->where('name', 'news'))->inRandomOrder()->limit(5)->get();
        $eventsList = Module::with('type')->whereHas('type', fn ($q) => $q->where('name', 'event'))->latest()->limit(5)->get();
        $fasilitasList = Module::with('type')->whereHas('type', fn ($q) => $q->where('name', 'fasilitas-umum'))->latest()->limit(5)->get();
        $menuSlug = $menu->slug;
        // dd($slug);
        // Handle berita detail

        if($content_slug){

                $newsDetail = Module::where('slug', $content_slug)
                    ->whereHas('type', fn ($q) => $q->where('name', 'news'))
                    ->first();
                    if($newsDetail){

                    $newsList = Module::with('type')
                                        ->whereHas('type', fn ($q) => $q->where('name', 'news'))
                                        ->where('id', '!=', $newsDetail->id)
                                        ->inRandomOrder()
                                        ->limit(5)
                                        ->get();
                        // dd($newsList);

                    return view('pages_frontend.berita.showBerita', compact('newsDetail', 'menu','newsList','menuSlug'));
                }


                $eventDetail = Module::where('slug', $content_slug)
                ->whereHas('type', fn ($q) => $q->where('name', 'event'))
                ->first();



                if ($eventDetail) {
                    $eventsList = Module::with('type')
                                        ->whereHas('type', fn ($q) => $q->where('name', 'event'))
                                        ->where('id', '!=', $eventDetail->id)
                                        ->inRandomOrder()
                                        ->limit(5)
                                        ->get();

                    return view('pages_frontend.events.showEvent', compact('eventDetail', 'menu','eventsList','menuSlug'));
                }

                $fasilitasDetail = Module::where('slug', $content_slug)
                ->whereHas('type', fn ($q) => $q->where('name', 'fasilitas-umum'))
                ->first();

                if ($fasilitasDetail) {
                        $fasilitasList = Module::with('type')
                        ->whereHas('type', fn ($q) => $q->where('name', 'fasilitas-umum'))
                        ->where('id', '!=', $fasilitasDetail->id)
                        ->inRandomOrder()
                        ->limit(5)
                        ->get();
                    return view('pages_frontend.fasilitas-umum.showFasilitas', compact('fasilitasDetail', 'menu','fasilitasList','menuSlug'));
                }
            }

            if ($slug == 'informasi-publik') {
                $search = $request->get('search');

                $data = InformasiPublik::when($search, function ($query, $search) {
                    return $query->where('judul', 'like', '%' . $search . '%')
                                 ->orWhere('kategori', 'like', '%' . $search . '%');
                })->latest()->paginate(5);

                if ($request->ajax()) {
                    return response()->json([
                        'data' => view('pages_frontend.informasi-publik.data', compact('data'))->render(),
                        'pagination' => (string) $data->links('vendor.pagination.bootstrap-4')
                    ]);
                }
            }

        $data = DataPenduduk::all();

        // Handle halaman landing biasa
        $modulePositions = $menu->modulePositions()->with(['module', 'module.type'])->orderBy('order')->get();

            // dd($menuSlug);
        $viewPath = 'pages_frontend.' . $slug . '.index';
            // dd($viewPath);

        if (View::exists($viewPath)) {
            return view($viewPath, compact('menu', 'newsList', 'modulePositions', 'eventsList','data','menuSlug'));
        }

        abort(404);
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

}
