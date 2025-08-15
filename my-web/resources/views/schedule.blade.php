@extends('layouts.main')

@section('title', 'Schedule')

@section('content')
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    table, th, td {
        border: 1px solid black;
        text-align: center;
    }
    tr {
        height: 4em;
    }
</style>

<main>
    <table>
        <caption>Schedule</caption>
        <thead>
            <tr>
                <th>Time</th>
                <th colspan="2">08:00 - 09:00</th>
                <th colspan="2">09:00 - 10:00</th>
                <th colspan="2">10:00 - 11:00</th>
                <th colspan="2">11:00 - 12:00</th>
                <th colspan="2">12:00 - 13:00</th>
                <th colspan="2">13:00 - 14:00</th>
                <th colspan="2">14:00 - 15:00</th>
                <th colspan="2">15:00 - 16:00</th>
                <th colspan="2">16:00 - 17:00</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Mo</th>
                <td colspan="3"></td>
                <td colspan="3">HCM IN DIG BUS</td>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2">Information Systems for ERP</td>
                <td colspan="2">Knowledge Management Systems</td>
                <td colspan="4"></td>    
            </tr>
            <tr>
                <th>Tu</th>
                <td colspan="4"></td>
                <td colspan="6">Information Technology for Production System</td>
                <td colspan="8"></td>
            </tr>
            <tr>
                <th>We</th>
                <td colspan="6">Preparation for Work Integrated</td>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="8"></td>
            </tr>
            <tr>
                <th>Th</th>
                <td colspan="4"></td>
                <td colspan="4">HCM IN DIG BUS</td>
                <td colspan="2"></td>
                <td colspan="2">Information Systems for ERP</td>
                <td colspan="2">Knowledge Management Systems</td>
                <td colspan="4"></td>
            </tr>
            <tr>
                <th>Fr</th>
                <td colspan="8"></td>
                <td colspan="2"></td>
                <td colspan="6">Web Programming</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>
</main>

@endsection
