@extends('layouts.main', [
'title' => 'Payment: Result',
])
 
@section('content')
 
<main>
    <dl class="app-cmp-data-detail">
        <dt>Price Excluded VAT</dt>
        <dd>
            <span class="app-cl-number -cl-result">{{ number_format($price, 2) }}</span>
        </dd>
 
        @if ($vat)
        <dt>VAT Cost (7%)</dt>
        <dd>
            <span class="app-cl-number -cl-result">{{ number_format($vatCost, 2) }}</span>
        </dd>
        <dt class="final-num">Price Included VAT</dt>
        <dd>
            <span class="app-cl-number -cl-result final-num final-value">{{ number_format($piv, 2) }}</span>
        </dd>
        @else
        <dt></dt>
        <dd><p class="pay-cal">No VAT</p></dd>
        @endif
 
        @if ($tax)
        <dt>TAX Cost ({{ $taxpct }}%)</dt>
        <dd>
            <span class="app-cl-number -cl-result">{{ number_format($taxCost, 2) }}</span>
        </dd>
        @else
        <dt></dt>
        <dd><p class="pay-cal">No TAX</p></dd>
        @endif
 
        <dt class="final-num">Payment</dt>
        <dd>
            <span class="app-cl-number -cl-result final-num final-value">{{ number_format($payment, 2) }}</span>
        </dd>
    </dl>
</main>
 
@endsection