@extends('layouts.main', [
'title' => 'Payment: Form',
])
 
@section('content')
 
<main>
    <form action="{{ route('payment.result') }}" method="post">
        @csrf
        <div class="app-cmp-form-detail pay-prc">
            <label for="inp-price">Price:</label>
            <input id="inp-price" type="number" name="price" step="0.01" required />
        </div>
        <dl class="type-radio vat">
            <dt><label><input type="checkbox" name="vat" value="vat" />Has VAT (7%):</label></dt>
            <dd>
                <label><input type="radio" name="vat-prc" value="inc" required>VAT included in price</label>
                <label><input type="radio" name="vat-prc" value="exc" required>VAT excluded in price</label>
            </dd>
           
        </dl>
        <dl class="type-radio tax">
            <dt><label><input type="checkbox" name="tax" value="tax" />Has TAX:</label></dt>
            <dd>
                <label><input type="radio" name="tax-pct" value="5" required>5%</label>
                <label><input type="radio" name="tax-pct" value="3" required>3%</label>
                <label><input type="radio" name="tax-pct" value="2" required>2%</label>
                <label><input type="radio" name="tax-pct" value="1" required>1%</label>
            </dd>
        </dl>
 
 
        <div class="app-cmp-form-actions">
            <button type="submit">Submit</button>
        </div>
    </form>
</main>
 
@endsection