@extends('layouts.main', [
    'title' => $title,
])

@section('content')
    <form action="{{ route('categories.list') }}" method="get" class="app-cmp-search-form">
        <div class="app-cmp-form-detail">
            <label for="app-inp-search-term">Search</label>
            <input id="app-inp-search-term" type="text" name="term" value="{{ $criteria['term'] }}" />
        </div>
        <div class="app-cmp-form-actions">
            <button type="submit">Search</button>
            <a href="{{ route('categories.list') }}">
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
                </tr>
            </thead>

            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category['code'] }}</td>
                        <td>{{ $category['name'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
@endsection
