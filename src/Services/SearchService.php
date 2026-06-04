<?php

declare(strict_types=1);

namespace App\Services;

class SearchService
{
    public function search(string $query, string $source): array
    {
        if ($source === 'google') {
            return $this->searchGoogle($query);
        }

        return $this->searchMif($query);
    }

    private function searchGoogle(string $query): array
    {
        $url = 'https://www.googleapis.com/books/v1/volumes?q='.urlencode($query);

        $response = $this->fetchUrl($url);

        if ($response === null) {
            return [];
        }

        $data = json_decode($response, true);

        if (!isset($data['items']) || !is_array($data['items'])) {
            return [];
        }

        $books = [];
        foreach ($data['items'] as $item) {
            $info = $item['volumeInfo'] ?? [];
            $books[] = [
                'id' => $item['id'] ?? null,
                'title' => $info['title'] ?? 'Unknown',
                'authors' => $info['authors'] ?? [],
                'description' => $info['description'] ?? null,
                'publisher' => $info['publisher'] ?? null,
                'published_date' => $info['publishedDate'] ?? null,
                'thumbnail' => $info['imageLinks']['thumbnail'] ?? null,
                'source' => 'google',
            ];
        }

        return $books;
    }

    private function searchMif(string $query): array
    {
        $url = 'https://www.mann-ivanov-ferber.ru/book/search.ajax?q='.urlencode($query);

        $response = $this->fetchUrl($url);

        if ($response === null) {
            return [];
        }

        $data = json_decode($response, true);

        if (!is_array($data)) {
            return [];
        }

        $books = [];
        foreach ($data as $item) {
            $books[] = [
                'id' => null,
                'title' => $item['title'] ?? $item['name'] ?? 'Unknown',
                'url' => $item['url'] ?? $item['link'] ?? null,
                'description' => $item['description'] ?? null,
                'source' => 'mif',
            ];
        }

        return $books;
    }

    private function fetchUrl(string $url): ?string
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: LibraryAPI/1.0\r\n",
                'timeout' => 10,
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);

        return $response !== false ? $response : null;
    }
}
