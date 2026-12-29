<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use Illuminate\Http\Request;

class DealerController extends Controller
{
    public function index(Request $request)
    {
        $regions = Dealer::query()
            ->select('region')
            ->selectRaw('count(*) as total')
            ->groupBy('region')
            ->orderBy('region')
            ->get();

        $dealers = Dealer::query()
            ->when($request->filled('region') && $request->input('region') !== 'All', fn ($q) => $q->where('region', $request->input('region')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->input('q').'%';
                $query->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('note', 'like', $term));
            })
            ->orderBy('name')
            ->get();

        return view('dealers.index', [
            'dealers' => $dealers,
            'regions' => $regions,
            'current' => $request->input('region', 'All'),
        ]);
    }
}