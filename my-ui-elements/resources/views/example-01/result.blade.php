@extends('layouts.main', [
    'title' => 'Example 01: Result',
])

@section('content')
    <style>
        .-cl-result {
            display: inline-block;
            width: 14ch;
        }
    </style>

    <main>
        <dl class="app-cmp-data-detail">
            <dt>Price</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($price, 2) }}</span>
            </dd>

            <dt>Discount (%)</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($discount, 2) }}</span>
            </dd>

            <dt>Discount Cost</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($discountCost, 2) }}</span>
            </dd>

            <dt>Net Price</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($netPrice, 2) }}</span>
            </dd>
        </dl>
    </main>
@endsection