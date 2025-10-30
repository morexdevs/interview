@extends('layouts.app')
@section('content')
    <h2>Invoice: {{ $invoice->invoice_no }}</h2>
    <div>
        <strong>Customer:</strong> {{ $invoice->customer->name }} <br>
        <strong>Date:</strong> {{ $invoice->invoice_date->format('Y-m-d') }} <br>
        <strong>Due:</strong> {{ $invoice->due_date->format('Y-m-d') }} <br>
    </div>
    <table class="w-full mt-4 bg-white">
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Unit</th>
                <th>Discount</th>
                <th>Line</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $it)
                <tr>
                    <td>{{ $it->product->name }}</td>
                    <td>{{ $it->qty }}</td>
                    <td>{{ number_format($it->unit_price,2) }}</td>
                    <td>{{ $it->discount }}%</td>
                    <td>{{ number_format($it->subtotal,2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">
        <p>Subtotal: {{ number_format($invoice->subtotal,2) }}</p>
        <p>Tax: {{ number_format($invoice->tax,2) }}</p>
        <p>Total: {{ number_format($invoice->total,2) }}</p>
    </div>
@endsection
