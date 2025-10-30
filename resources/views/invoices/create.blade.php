@extends('layouts.app')
@section('content')
<h2 class="text-xl mb-3">Create Invoice</h2>
<form method="POST" action="{{ route('invoices.store') }}" id="invoice-form">
   @csrf
   <div>
      <label>Customer</label>
      <select name="customer_id" required>
         <option value="">-- select --</option>
         @foreach($customers as $c)
            <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->email }})</option>
         @endforeach
      </select>
   </div>
   <div>
      <label>Invoice Date</label>
      <input type="date" name="invoice_date" value="{{ date('Y-m-d') }}"
         required>
      <label>Due Date</label>
      <input type="date" name="due_date" value="{{ date('Y-m-d',
         strtotime('+7 days')) }}" required>
   </div>
   <h3 class="mt-4">Items</h3>
   <table id="items-table" class="w-full mb-4">
      <thead>
         <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Unit Price</th>
            <th>Discount %</th>
            <th>Line Total</th>
            <th>Action</th>
         </tr>
      </thead>
      <tbody>

      </tbody>
   </table>
   <button type="button" id="add-row">Add Item</button>
   <div class="mt-4">
      <strong>Subtotal:</strong> <span id="subtotal">0.00</span>
      <strong>Tax:</strong> <span id="tax">0.00</span>
      <strong>Total:</strong> <span id="total">0.00</span>
   </div>
   <div class="mt-4">
      <button type="submit">Save Invoice</button>
   </div>
</form>
<script>
   const products = @json($products->map(fn($p)=>['id'=>$p->id,'name'=>$p->name,'price'=>$p->price]));
   function rowHtml(){
    return `
    <tr>
    <td>
    <select name="items[][product_id]" class="product-select" required>
    <option value="">-- select --</option>
    ${products.map(p=>`<option value="${p.id}" data-price="$
   {p.price}">${p.name}</option>`).join('')}
    </select>
    </td>
   
    <td><input type="number" name="items[][qty]" value="1" min="1"
   class="qty"></td>
    <td><input type="number" name="items[][unit_price]" step="0.01"
   class="unit_price"></td>
    <td><input type="number" name="items[][discount]" step="0.01"
   class="discount" value="0"></td>
    <td class="line_total">0.00</td>
    <td><button type="button" class="remove">Remove</button></td>
    </tr>`;
   }
   function recalc(){
    let subtotal = 0;
    document.querySelectorAll('#items-table tbody tr').forEach(tr=>{
    const qty = parseFloat(tr.querySelector('.qty').value||0);
    const unit = parseFloat(tr.querySelector('.unit_price').value||0);
    const disc = parseFloat(tr.querySelector('.discount').value||0);
    let line = qty * unit;
    if(disc>0) line = line - (line * (disc/100));
    tr.querySelector('.line_total').innerText = line.toFixed(2);
    subtotal += line;
    });
    const tax = subtotal * ({{ config('invoice.tax_percent') }} / 100);
    document.getElementById('subtotal').innerText = subtotal.toFixed(2);
    document.getElementById('tax').innerText = tax.toFixed(2);
    document.getElementById('total').innerText = (subtotal+tax).toFixed(2);
   }
   
   document.getElementById('add-row').addEventListener('click', ()=>{
    const tbody = document.querySelector('#items-table tbody');
    tbody.insertAdjacentHTML('beforeend', rowHtml());
    attachRowEvents();
   });
   function attachRowEvents(){
    document.querySelectorAll('#items-table tbody tr').forEach(tr=>{
   tr.querySelectorAll('.qty, .unit_price, .discount').forEach(el=>el.addEventListener('input',
   recalc));
    tr.querySelector('.remove').addEventListener('click',
   ()=>{ tr.remove(); recalc(); });
    tr.querySelector('.product-select').addEventListener('change',
   function(){
    const price = this.selectedOptions[0]?.dataset?.price || 0;
    tr.querySelector('.unit_price').value = price;
    recalc();
    });
    });
   }
   // add initial row
   document.getElementById('add-row').click();
</script>
@endsection