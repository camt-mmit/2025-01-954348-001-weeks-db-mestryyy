<?php

namespace App\Http\Controllers;

abstract class SearchableController extends Controller
{
    const array ITEMS = [];

    /**
     * Prepare criteria with default values
     */
    protected function prepareCriteria(array $criteria): array
    {
        return [
            'term'      => null, // search keyword (code or name)
            'min_price' => null, // minimum price
            'max_price' => null, // maximum price
            'category'  => null, // category filter
            ...$criteria,
        ];
    }

    /**
     * Filter items by search term in code or name (case-insensitive)
     */
    protected function filterByTerm(array $items, string $term): array
    {
        if ($term === '') return $items;

        return array_filter($items, function ($item) use ($term) {
            $nameMatch = isset($item['name']) && stripos($item['name'], $term) !== false;
            $codeMatch = isset($item['code']) && stripos($item['code'], $term) !== false;
            return $nameMatch || $codeMatch;
        });
    }

    /**
     * Filter items by price range safely
     */
    protected function filterByPriceRange(array $items, ?float $minPrice, ?float $maxPrice): array
    {
        return array_filter($items, function ($item) use ($minPrice, $maxPrice) {
            if (!isset($item['price'])) return false;
            $price = (float)$item['price'];
            if ($minPrice !== null && $price < $minPrice) return false;
            if ($maxPrice !== null && $price > $maxPrice) return false;
            return true;
        });
    }

    /**
     * Filter items by category
     */
    protected function filterByCategory(array $items, ?string $category): array
    {
        if (!$category) return $items;

        return array_filter($items, function ($item) use ($category) {
            return isset($item['categories']) && is_array($item['categories']) && in_array($category, $item['categories']);
        });
    }

    /**
     * General filter combining term, price range, and category
     */
    protected function filter(array $items, array $criteria): array
    {
        $criteria = $this->prepareCriteria($criteria);

        if ($criteria['term'] !== null) {
            $items = $this->filterByTerm($items, $criteria['term']);
        }

        if ($criteria['min_price'] !== null || $criteria['max_price'] !== null) {
            $items = $this->filterByPriceRange(
                $items,
                $criteria['min_price'] !== null ? (float)$criteria['min_price'] : null,
                $criteria['max_price'] !== null ? (float)$criteria['max_price'] : null
            );
        }

        if ($criteria['category'] !== null) {
            $items = $this->filterByCategory($items, $criteria['category']);
        }

        return array_values($items); // reindex array
    }

    /**
     * Search items with optional list
     */
    public function search(array $criteria, array $items = []): array
    {
        $itemsToSearch = !empty($items) ? $items : static::ITEMS;
        return $this->filter($itemsToSearch, $criteria);
    }

    /**
     * Find single item by code
     */
    public function find(string $code, array $items = []): ?array
    {
        $itemsToSearch = !empty($items) ? $items : static::ITEMS;

        foreach ($itemsToSearch as $item) {
            if (isset($item['code']) && $item['code'] === $code) {
                return $item;
            }
        }

        return null;
    }
}
