<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    const CATEGORIES = [
'CT001' => ['code' => 'CT001', 'name' => 'PHP'],
'CT002' => ['code' => 'CT002', 'name' => 'JavaScript'],
'CT003' => ['code' => 'CT003', 'name' => 'Python'],
];

   public function catelist(): View
   {
       return view('categories.catelist', [
        'category' => self::CATEGORIES,
    ]);
   }
   
   public function view(string $categoryCode): View
   {
      return view('categories.view', [
          'category' => self::CATEGORIES[$categoryCode] ,
          'products' =>ProductController::PRODUCTS,
      ]);
   }

}
