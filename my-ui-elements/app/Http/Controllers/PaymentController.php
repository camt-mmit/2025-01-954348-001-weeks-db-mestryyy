<?php
 
namespace App\Http\Controllers;
 
use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;
 
class PaymentController extends Controller
{
    function showForm(): View
    {
        return view('payment.form');
    }
 
    function showResult(ServerRequestInterface $request): View
    {
        $data = $request->getParsedBody();
        $price = $data['price'];
        $vat = $data['vat'] ?? 0;
        $tax = $data['tax'] ?? 0;
        $vatprc = $data['vat-prc'];
        $taxpct = $data['tax-pct'];
 
        $pev= $price;
        $vatCost = 0;
 
        if ($vat) {
            if ($vatprc == 'inc') {
                $pev = $price * (100/107);
                $vatCost = $price - $pev;
            }
            else {
                $pev = $price;
                $vatCost = $price * (7/100);
            }
        }
       
        $taxCost = 0;
        if ($tax) {
            $taxCost = $pev * ($taxpct/100);
        }
 
        $piv = $pev + $vatCost;
        $payment = $piv - $taxCost;
 
        return view('payment.result', [
            'price' => $price,
            'vat' => $vat,
            'piv' => $piv,
            'tax' => $tax,
            'vatCost' => $vatCost,
            'taxCost' => $taxCost,
            'payment' => $payment,
            'vatprc' => $vatprc,
            'taxpct' => $taxpct,
            'pev' => $pev,
        ]);
 
    }    
}