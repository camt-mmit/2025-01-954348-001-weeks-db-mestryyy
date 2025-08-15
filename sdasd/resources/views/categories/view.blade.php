@extends('layouts.main')

@section('title', $product['name'])

@section('content')
    <style>
        dl {
            display: grid;
            grid-template-columns: auto 1fr;
        }

        dt {
            display: flex;
            flex-direction: row;
            font-weight: bold;
        }

        dt::after {
            content: '::';
            padding-left: 1ch;
            padding-right: 1ch;
            margin-left: auto;
        }
    </style>

    <main>
        @foreach ($products as $product)
            @if ($product['catCode'] === $category['code'])
                <div style="margin-bottom: 2rem;">
                    <div>
                        <img src="{{ asset("images/products/{$product['code']}.jpg") }}"
                            alt="Image of {{ $product['name'] }}" class="app-cmp-product-image" />
                    </div>

                    <dl>
                        <dt>Code</dt>
                        <dd><em>{{ $product['code'] }}</em></dd>

                        <dt>Category</dt>
                        <dd><em style="color: blue;">{{ $category['name'] }}</em></dd>

                        <dt>Name</dt>
                        <dd>
                            <span>{{ $product['name'] }}</span>
                            <p>{{ $product['description'] }}</p>
                        </dd>
                    </dl>
                </div>
            @endif
        @endforeach
    </main>
@endsection
