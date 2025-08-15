@extends('layouts.main')

@section('title', $category['name'] ?? 'All Categories')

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
        <table>
            <caption>
                {{ isset($category) ? "Products in category: {$category['name']}" : 'Categories List' }}
            </caption>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                </tr>
            </thead>
            <tbody>
                @isset($category)
                    @foreach ($products as $product)
                        @if ($product['catCode'] === $category['code'])
                            <tr>
                                <td>
                                    <a href="{{ route('products.view', ['product' => $product['code']]) }}">
                                        <em>{{ $product['code'] }}</em>
                                    </a>
                                </td>
                                <td>
                                    {{ $product['name'] }}
                                </td>
                            </tr>
                        @endif
                    @endforeach


                @else
                    @foreach ($categories as $cat)
                        <tr>
                            <td>
                                <a href="{{ route('categories.view', ['category' => $cat['code']]) }}">
                                    {{ $cat['code'] }}
                                </a>
                            </td>
                            <td>{{ $cat['name'] }}</td>
                        </tr>
                    @endforeach
                @endisset

            </tbody>
        </table>
    </main>
@endsection
