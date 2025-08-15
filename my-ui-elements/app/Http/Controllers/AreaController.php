<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;

class AreaController extends Controller
{
    function showArea(): View
    {
        return view('area.area');
    }

    function showAreaResult(ServerRequestInterface $request): View
    {
        $data = $request->getParsedBody();
        $Type = $data['Type'];
        $Width = (float)$data['width'];
        $Height =  (float)$data['height'];
        if ($Type === 'Regtangular') {
            $Area = $Width * $Height;
        } elseif ($Type === 'Triangle') {
            $Area = 0.5 * $Width * $Height;
        } else {
            $Area = 0;
        }

        return view('area.arearesult', [
        'Type' => $Type,
        'Width' => $Width,
        'Height' => $Height,
        'Area' => $Area,
        ]);
    }
}