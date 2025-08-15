@extends('layouts.main' , [
    'title' => '$product['catCode']',
])

@section('content')
<style>
    table {
        border-collapse: collapse;
    }

    table,
    th,
    td {
        border: 1px solid black;
    }

    .app-cmp-product-image {
        width: 64px;
    }
</style>
<main>
    <div class="">
        <td>
            <img src="{{ asset("img/product/{$product['code']}.jpg") }}" alt="Image Of {{ $product['name'] }}">
        </td>
    </div>

    <dl>
        <dt>Code</dt>
        <dd>
            <em>{{ $product['code'] }}</em>
        </dd>

        <dt>Category</dt>
        <dd>
            <em style="color: blue;">{{ $product['catCode'] }}</em>
        </dd>

        <dt>Name</dt>
        <dd>
            <span>{{ $product['name'] }}</span>
        </dd>
    </dl>
</main>
@endsection
