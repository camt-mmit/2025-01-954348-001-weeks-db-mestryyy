@extends('layouts.main', [
'title' => $title,
])

@section('content')
<form action="{{ route('products.list') }}" method="get" class="product-search-form">

    <div class="form-row">
        <label class="search-label">Search</label>
        <input type="text" name="term" value="{{ $criteria['term'] }}">
    </div>

    <div class="form-row">
        <label class="search-label">Min Price</label>
        <input type="number" name="min_price" value="{{ $criteria['min_price'] }}" step="0.01">

        {{-- ปุ่ม Search และ X อยู่ในกล่องเดียวกัน --}}
        <div class="button-group">
            <button type="submit" class="btn">Search</button>
            <a href="{{ route('products.list') }}">
                <button type="button" class="btn">X</button>
            </a>
        </div>
    </div>

    <div class="form-row">
        <label class="search-label">Max Price</label>
        <input type="number" name="max_price" value="{{ $criteria['max_price'] }}" step="0.01">
    </div>
</form>






<main>
    <table class="mul-tab">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Category</th>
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
                    <a href="{{ route('categories.view', ['category' => $productCategory['code']]) }}" class="cat-link">
                        {{ $productCategory['name']  }}
                    </a>
                    @if (!$loop->last)&nbsp;<b>|</b>&nbsp;@endif
                    @endforeach
                </td>
                <td class="app-cl-number">{{ number_format($product['price'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection
