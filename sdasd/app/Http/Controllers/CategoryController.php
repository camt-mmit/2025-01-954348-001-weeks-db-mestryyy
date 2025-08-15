<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    const CATEGORIES = [ 
        'CT001' => ['code' => 'CT001', 'name' => 'PHP'], 
        'CT002' => ['code' => 'CT002', 'name' => 'JavaScript'],  
        'CT003' => ['code' => 'CT003', 'name' => 'Python'], 
    ]; 

    public function list(): View
    {
        return view('categories.list', [
            'category' => self::CATEGORIES, 
        ]);
    }

    public function view(string $categoryCode): View
    {
        return view('categories.list', [
            'category' => self::CATEGORIES[$categoryCode],
            'products' => ProductController::PRODUCTS, 
        ]);
    }
}