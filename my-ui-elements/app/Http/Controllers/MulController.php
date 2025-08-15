<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;

class MulController extends Controller
{
    function showMul(): View
    {
        return view('mul.mul');
    }

    function showMulResult(ServerRequestInterface $request): View
    {
        $data = $request->getQueryParams();
        
        $n = (float)$data['n'];

        return view('mul.mulresult', [
        'n' => $n
        ]);
    }
}