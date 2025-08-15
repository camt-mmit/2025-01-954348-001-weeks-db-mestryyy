@extends('layouts.main', [
    'title' => 'Mul Tab: Form',
])

@section('content')
    <main>
        <form action="{{ route('mul.mulresult') }}" method="get">
            @csrf
            <div class="app-cmp-form-detail">
    <label><select name="n">
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
        <option value="6">6</option>
        <option value="7">7</option>
        <option value="8">8</option>
        <option value="9">9</option>
        <option value="10">10</option>
        <option value="11">11</option>
        <option value="12">12</option>
    </select>
    </label><br />
            </div>

            <div class="app-cmp-form-actions">
                <button type="submit">Submit</button>
            </div>
        </form>
    </main>
@endsection