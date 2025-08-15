@extends('layouts.main' , [
'title' => $product['name'],
])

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
    <div style="text-align: center;">
            <img src="{{ asset("img/product/{$product['code']}.jpg") }}" alt="Image Of {{ $product['name'] }}">
    </div>

    <dl class="app-cmp-data-detail">
        <dt>Code</dt>
        <dd>
            <em class="color-orange">{{ $product['code'] }}</em>
        </dd>

        <dt>Category</dt>
        <dd>

            <a href="{{ route('categories.view',[
                    'category' =>  $product['catCode'],
                    ])
                    }}"><em class="color-green">{{ $category['name'] }}</em></a>

        </dd>

        <dt>Name</dt>
        <dd>
            <span><em class="color-green">{{ $product['name'] }}</span></em>

            <pre> {{ $product['description'] }}</pre>
        </dd>


    </dl>
</main>
@endsection