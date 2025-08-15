@extends('layouts.main', [
    'title' => $title,
])

@section('content')
    <form action="{{ route('products.list') }}" method="get" method="get" class="app-cmp-search-form">
        <div class="app-cmp-form-detail">
            <label for="app-inp-search-term">Search</label>
            <input id="app-inp-search-term" type="text" name="term" value="{{ $criteria['term'] }}" />
        </div>
        <div class="app-cmp-form-actions">
            <button type="submit">Search</button>
            <a href="{{ route('products.list') }}">
                <button type="button">X</button>
            </a>
        </div>
    </form>

    <main>
        <table class="app-cmp-data-list">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Catetories</th>
                    <th>Price</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product['code'] }}</td>
                        <td>{{ $product['name'] }}</td>
                        <td>
                            @foreach ($product['categories'] as $productCategory)
                                {{ $productCategory['name'] }}&nbsp;
                            @endforeach
                        </td>
                        <td class="app-cl-number">{{ number_format($product['price'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
@endsection
