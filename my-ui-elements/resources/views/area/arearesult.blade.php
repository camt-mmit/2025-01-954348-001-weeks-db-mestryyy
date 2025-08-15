@extends('layouts.main', [
    'title' => 'Area : Result',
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
            <dt>Type</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ ($Type) }}</span>
            </dd>

            <dt>Discount (%)</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($Width, 2) }}</span>
            </dd>

            <dt>Discount Cost</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($Height, 2) }}</span>
            </dd>

            <dt>Net Price</dt>
            <dd>
                <span class="app-cl-number -cl-result">{{ number_format($Area, 2) }}</span>
            </dd>
        </dl>
    </main>
@endsection