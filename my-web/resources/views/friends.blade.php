@extends('layouts.main')

@section('title','Friends')

@section('content')
    <style>
            table {
        border-collapse: collapse;
        }
        table, th, td {
        border: 1px solid black;
        text-align: center;
        }
    </style>

    <main>
        <table>
            <caption>My Best Friends</caption>
            <colgroup>
                <col style="width: 20ch;"/>
                <col style="width: 20ch;"/>
                <col style="width: 10ch;"/>
            </colgroup>
            <thead>
                <tr>
                    <th>Firstname</th>
                    <th>Lastname</th>
                    <th>Student ID</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Krongphop</td>
                    <td>Pasukjit</td>
                    <td>662110018</td>
                </tr>
                <tr>
                    <td>Jaruvit</td>
                    <td>Janphilom</td>
                    <td>662110019</td>
                </tr>
                <tr>
                    <td>Chuleeporn</td>
                    <td>Chaikam</td>
                    <td>662110029</td>
                </tr>
            <tbody>
        </table>
    </main>
@endsection