<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;

class CategoryController extends SearchableController
{
    const array ITEMS = [
        ['code' => 'CT001', 'name' => 'PHP'],
        ['code' => 'CT002', 'name' => 'Javascript'],
        ['code' => 'CT003', 'name' => 'Typescript'],
        ['code' => 'CT004', 'name' => 'Python'],
    ];

    private string $title = 'Categories';

    /**
     * Replace category codes in products with category details
     */
    private function prepareCategory(array $products): array
    {
        foreach ($products as $key => $product) {
            if (!isset($product['categories']) || !is_array($product['categories'])) {
                $products[$key]['categories'] = [];
                continue;
            }

            $categories = [];
            foreach ($product['categories'] as $catCode) {
                $cat = $this->find($catCode);
                if ($cat) {
                    $categories[] = $cat;
                }
            }
            $products[$key]['categories'] = $categories;
        }

        return $products;
    }

    /**
     * List all categories with optional search/filter
     */
    public function list(ServerRequestInterface $request): View
    {
        $criteria = $this->prepareCriteria($request->getQueryParams());
        $categories = $this->search($criteria);

        return view('categories.list', [
            'title' => "{$this->title}: List",
            'criteria' => $criteria,
            'categories' => $categories,
        ]);
    }

    /**
     * View a single category and its products with filtering
     */
    public function view(
        string $categoryCode,
        ServerRequestInterface $request,
        ProductController $productController,
    ): View {
        // Get search/filter criteria from request
        $criteria = $this->prepareCriteria($request->getQueryParams());

        // List all categories (optional search)
        $categories = $this->search($criteria);

        // Find category details
        $category = $this->find($categoryCode);
        if (!$category) {
            abort(404);
        }

        // Filter products by the selected category
        $criteria['category'] = $categoryCode;
        $products = $this->search($criteria, ProductController::ITEMS);

        // Replace category codes with category details
        $products = $this->prepareCategory($products);

        return view('categories.view', [
            'category' => $category,
            'products' => $products,
            'criteria' => $criteria,
            'categories' => $categories,
        ]);
    }
}
