<?php

namespace App\Services;

use App\Models\Search;

class SearchService
{
    public function getTrendingValues()
    {
        return Search::select('value', \DB::raw('count(*) as total'))
            ->groupBy('value')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('value');
    }

    public function create(string $data)
    {
        return Search::create([
            'value' => $data
        ]);
    }
}