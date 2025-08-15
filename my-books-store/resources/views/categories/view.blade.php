@extends('layouts.main' ,[
    'title' => $category['name'],
    'titleClasses' => 'color-orange',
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
    <table class="app-cmp-data-list">
        <caption>Product List <em class="color-orange">{{ $category['name'] }}</em></caption>
        <thead>
            <tr>
                <th>Image</th>
                <th>Code</th>

                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product )
            @if ($product['catCode']===$category['code'])
            <tr>
                <td>
                    <img src="{{ asset("img/product/{$product['code']}.jpg") }}" alt="Image Of {{ $product['name'] }}" class="app-cmp-product-image">
                </td>
                <td>
                    <a href="{{ route('products.view',[
                    'product' => $product['code'],
                    ]) }}"><em class="color-orange">{{ $product['code'] }}</em></a>

                </td>

                <td>
                    <span>{{ $product['name'] }}</span>
                </td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
</main>
@endsection

