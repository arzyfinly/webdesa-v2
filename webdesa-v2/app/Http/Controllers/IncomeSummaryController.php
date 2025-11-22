<?php

namespace App\Http\Controllers;

use App\Models\IncomeSummary;
use App\Models\Period;
use App\Models\ApbdesCategory;
use App\Models\ApbdesItem;
use Illuminate\Http\Request;

class IncomeSummaryController extends Controller
{
    public function index(Request $request)
    {
        $periods = Period::all();
        $selectedPeriod = $request->get('period_id', $periods->first()?->id);

        $summaries = ApbdesCategory::where('type', 'pemasukan')->with(['items' => function ($q) use ($selectedPeriod) {
            $q->where('period_id', $selectedPeriod);
        }])->get();

        return view('income_summary.index', compact('periods', 'selectedPeriod', 'summaries'));
    }
}
