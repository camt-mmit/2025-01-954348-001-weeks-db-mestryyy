@extends('layouts.main', [
    'title' => 'Mul Tab: Result',
])

@section('content')
    <style>
        table {
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
            padding: 0.5em;
            text-align: center;
        }
    </style>

    <main>
        <table>
            <thead>
            <tr>
            @for ($i = 2; $i <= $n; $i++)
                <th>{{ $i }}</th>
            @endfor
            </tr>
                    @for ($j = 1; $j <= 12; $j++)
                    <tr>
                        @for ($i = 2; $i <= $n; $i++)
                        <td>{{ $i * $j }}</td>
                    @endfor
                </tr>
            @endfor
        </table>
    </main>
@endsection