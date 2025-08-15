<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;

class ProductController extends SearchableController
{
    const array ITEMS = [
        [
            'code' => 'PD001',
            'name' => 'PHP & Javascript',
            'categories' => ['CT001', 'CT002'],
            'price' => 350.00,
        ],
        [
            'code' => 'PD002',
            'name' => 'Javascript inaction',
            'categories' => ['CT002'],
            'price' => 250.75,
        ],
        [
            'code' => 'PD003',
            'name' => 'Introduction to PHP',
            'categories' => ['CT001'],
            'price' => 300.00,
        ],
        [
            'code' => 'PD004',
            'name' => 'Javascript vs Typescript',
            'categories' => ['CT002', 'CT003'],
            'price' => 125.00,
        ],
        [
            'code' => 'PD005',
            'name' => 'SPA with PHP and Angular',
            'categories' => ['CT001', 'CT003'],
            'price' => 450.50,
        ],
        [
            'code' => 'PD006',
            'name' => 'Typescript in Python',
            'categories' => ['CT003', 'CT004'],
            'price' => 560.00,
        ],
        [
            'code' => 'PD007',
            'name' => 'Python 101',
            'categories' => ['CT004'],
            'price' => 450.00,
        ],
        [
            'code' => 'PD008',
            'name' => 'Javascript in Python',
            'categories' => ['CT002', 'CT004'],
            'price' => 535.00,
        ],
        [
            'code' => 'PD009',
            'name' => 'Advance Python',
            'categories' => ['CT004'],
            'price' => 1200.00,
        ],
        [
            'code' => 'PD010',
            'name' => 'SPA with Python and Typescript',
            'categories' => ['CT003', 'CT004'],
            'price' => 365.00,
        ],
    ];

    private string $title = 'Products';

    /**
     * Replace category codes in products with category details
     */
    public function prepareCategory(array $products, ?CategoryController $categoryController = null): array
    {
        if (!$categoryController) return $products;

        foreach ($products as $key => $product) {
            if (!isset($product['categories']) || !is_array($product['categories'])) {
                $products[$key]['categories'] = [];
                continue;
            }

            $categories = [];
            foreach ($product['categories'] as $catCode) {
                $cat = $categoryController->find($catCode);
                if ($cat) {
                    $categories[] = $cat;
                }
            }

            $products[$key]['categories'] = $categories;
        }

        return $products;
    }

    /**
     * List products with optional filtering
     */
    public function list(ServerRequestInterface $request, CategoryController $categoryController): View
    {
        // Prepare search/filter criteria from request
        $criteria = $this->prepareCriteria($request->getQueryParams());

        // Search products by term, price, or category
        $products = $this->search($criteria);

        // Replace category codes with full category details
        $products = $this->prepareCategory($products, $categoryController);

        return view('products.list', [
            'title' => "{$this->title}: List",
            'criteria' => $criteria,
            'products' => $products,
        ]);
    }

    /**
     * View single product details
     */
    public function view(string $productCode, CategoryController $categoryController): array
    {
        $product = $this->find($productCode);
        if (!$product) {
            abort(404);
        }

        $product = $this->prepareCategory([$product], $categoryController)[0];

        return $product;
    }
}
