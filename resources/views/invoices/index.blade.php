@extends('layouts.app')
@section('content')
<div class="flex justify-between mb-4">
   <h2 class="text-2xl">Invoices</h2>
   <a href="{{ route('invoices.create') }}" class="btn">Create Invoice</a>
</div>
<table class="w-full bg-white">
   <thead>
      <tr>
         <th>No</th>
         <th>Customer</th>
         <th>Date</th>
         <th>Due</
            th>
         <th>Status</th>
         <th>Total</th>
         <th>Actions</th>
      </tr>
   </thead>
   <tbody>
      @foreach($invoices as $inv)
      <tr>
         <td>{{ $inv->invoice_no }}</td>
         <td>{{ $inv->customer->name }}</td>
         <td>{{ $inv->invoice_date->format('Y-m-d') }}</td>
         <td>{{ $inv->due_date->format('Y-m-d') }}</td>
         <td>{{ $inv->status }}</td>
         <td>{{ config('invoice.currency') }} {{ number_format($inv->total,2) }}</td>
         <td>
            <a href="{{ route('invoices.show',$inv) }}">View</a>
            <a href="{{ route('invoices.edit',$inv) }}">Edit</a>
            <form method="POST" action="{{ route('invoices.destroy',$inv) }}" style="display:inline">@csrf @method('DELETE')<button>Delete</
               button>
            </form>
         </td>
      </tr>
      @endforeach
   </tbody>
</table>
<div class="mt-4">{{ $invoices->links() }}</div>
@endsection