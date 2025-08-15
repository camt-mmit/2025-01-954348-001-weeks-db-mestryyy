@extends('layouts.main' , [
    'title' => 'Product',
])

@section('content')

<main>
    <table class="app-cmp-data-list">
        <caption>Product List</caption>
        <thead>
            <tr>
                <th>Image</th>
                <th>Code</th>
                <th>Category</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product )
            <tr>
                <td>
                    <img src="{{ asset("img/product/{$product['code']}.jpg") }}" alt="Image Of {{ $product['name'] }}" class="app-cmp-product-image">
                </td>
                <td>
                    <a href="{{ route('products.view',[
                    'product' => $product['code'],
                    ]) }}"><em class="color-green">{{ $product['code'] }}</em></a>

                </td>
                <td>
                    <a href="{{ route('categories.view',[
                    'category' => $product['catCode'],
                    ]) }}"><em class="color-orange">{{ $categories[$product['catCode']]['name'] }}</em></a>

                </td>
                <td>
                    <span>{{ $product['name'] }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection

