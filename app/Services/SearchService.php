<?php

namespace App\Services;

use App\Models\Search;

class SearchService
{
    public function getAll()
    {
        return Search::latest()->get();
    }

    public function create(array $data)
    {
        return Search::create($data);
    }
}