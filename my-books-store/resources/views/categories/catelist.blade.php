@extends('layouts.main' , [
    'title' => 'Cagtegory',
])

@section('content')

<main>
    <table class="app-cmp-data-list">
        <caption>Categories List</caption>
        <thead>
            <tr>

                <th>Code</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($category as $categorys )
            <tr>
                <td>
                  <a href="{{ route('categories.view',[
                    'category' =>  $categorys['code'],
                    ])
                    }}"><em class="color-orange">{{ $categorys['name'] }}</em></a>
                </td>
                <td>
                    <em class="color-orange">{{ $categorys['name'] }}</em>

                </td>



                @endforeach
        </tbody>
    </table>
</main>

@endsection