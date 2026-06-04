<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\SearchService;

class SearchController
{
    private SearchService $searchService;

    public function __construct()
    {
        $this->searchService = new SearchService();
    }

    public function search(array $params): void
    {
        $query = Request::get('q', '');

        if (empty(trim($query))) {
            Response::json(['error' => 'Search query is required'], 422);

            return;
        }

        $source = Request::get('source', 'google');

        if (!in_array($source, ['google', 'mif'], true)) {
            Response::json(['error' => 'Source must be "google" or "mif"'], 422);

            return;
        }

        $books = $this->searchService->search(trim($query), $source);

        Response::json(['books' => $books]);
    }
}
