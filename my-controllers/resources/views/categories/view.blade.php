@extends('layouts.main', [
'title' => "Categories: " . $category['name'],
])


@section('content')
<form action="{{ route('categories.view', $category['code']) }}" method="get" class="app-cmp-search-form">
    <div class="app-cmp-form-detail">
        <label for="app-inp-search-term" class="app-inp-search-term">
            <b class="search">Search</b>
            <input id="app-inp-search-term" type="text" name="term" value="{{ $criteria['term'] }}" />
        </label>
        <label for="app-inp-search-detail" class="app-inp-search-term">
            <b class="search">Min Price</b>
            <input type="number" name="min_price" id="app-inp-search-term" value="{{ $criteria['min_price'] }}" step="0.01">
        </label>
        <label for="app-inp-search-detail" class="app-inp-search-term">
            <b class="search">Max Price</b>
            <input type="number" name="max_price" id="app-inp-search-term" value="{{ $criteria['max_price'] }}" step="0.01">
        </label>
    </div>
    
    <div class="app-cmp-form-actions">
        <button type="submit">Search</button>
        <a href="{{ route('categories.view', $category['code']) }}"><button type="button">X</button></a>
    </div>
</form>

<main>
    <table class="mul-tab">
        <caption>
            <h2>Products in <span style="color: #821e3b; font-style: italic;">{{ $category['name'] }}</span></h2>
        </caption>
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Categories</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
            @if (collect($product['categories'])->pluck('code')->contains($category['code']))
            <tr>
                <td>{{ $product['code'] }}</td>
                <td>{{ $product['name'] }}</td>
                <td>
                    @foreach ($product['categories'] as $cat)
                    <a href="{{ route('categories.view', $cat['code']) }}" class="cat-link">
                        {{ $cat['name'] }}
                    </a>
                    @if (!$loop->last) &nbsp;<b>|</b>&nbsp; @endif
                    @endforeach
                </td>
                <td class="app-cl-number">${{ number_format($product['price'], 2) }}</td>
            </tr>
            @endif
            @empty
            <tr>
                <td colspan="4" class="text-center">No products found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</main>
@endsection