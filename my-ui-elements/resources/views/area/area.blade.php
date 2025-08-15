@extends('layouts.main', [
    'title' => 'Area: Form',
])

@section('content')
    <main>
        <form action="{{ route('area.area') }}" method="post">
            @csrf
            <div class="app-cmp-form-detail">
                <b>Type</b>
                <label><input type="radio" name="Type" value="Regtangular" />Regtangular</label>
                <label><input type="radio" name="Type" value="Triangle" />Triangle</label><br>

                <label for="inp-width">Width</label>
                <input id="inp-width" type="number" name="width" step="0.01" required />

                <label for="inp-height">Height</label>
                <input id="inp-height" type="number" name="height" step="0.01" required />
            </div>

            <div class="app-cmp-form-actions">
                <button type="submit">Submit</button>
            </div>
        </form>
    </main>
@endsection