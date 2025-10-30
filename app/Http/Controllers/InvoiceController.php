<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
class InvoiceController extends Controller
{
    public function index(Request $request){
        $query = Invoice::with('customer');
        if($request->filled('status')) $query->where('status',$request->status);
        if($request->filled('search')) $query->where('invoice_no','like','%'.$request->search.'%');
        if($request->filled('from')) $query->whereDate('invoice_date','>=',$request->from);
        if($request->filled('to')) $query->whereDate('invoice_date','<=',$request->to);
        $invoices = $query->orderBy('invoice_date','desc')->paginate(10);
        return view('invoices.index', compact('invoices'));
    }


    public function create(){
        $customers = \App\Models\Customer::all();
        $products = Product::all();
        return view('invoices.create', compact('customers','products'));
    }


    public function store(StoreInvoiceRequest $request){
        $data = $request->validated();
        DB::transaction(function() use ($data, &$invoice) {
            // simple invoice number: INV-{Y}{id}
            $invoice = Invoice::create([
                'customer_id' => $data['customer_id'],
                'invoice_no' => 'TEMP',
                'invoice_date' => $data['invoice_date'],
                'due_date' => $data['due_date'],
                'status' => 'Draft',
            ]);
            $subtotal = 0;

            foreach($data['items'] as $it){
                $line = ($it['qty'] * $it['unit_price']);
                if(isset($it['discount']) && $it['discount'] > 0){
                    $line = $line - ($line * ($it['discount'] / 100));
                }
                $subtotal += $line;
                $invoice->items()->create([
                    'product_id' => $it['product_id'],
                    'qty' => $it['qty'],
                    'unit_price' => $it['unit_price'],
                    'discount' => $it['discount'] ?? 0,
                    'subtotal' => $line,
                ]);
            }
            $tax = round($subtotal * (config('invoice.tax_percent')/100), 2);
            $total = round($subtotal + $tax, 2);
            $invoice->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
            ]);
            // set invoice_no properly
            $invoice->invoice_no = 'INV-' . now()->format('Y') . '-' .str_pad($invoice->id,4,'0',STR_PAD_LEFT);
            $invoice->save();
        });
        return redirect()->route('invoices.index')->with('success','Invoice created');
    }


    public function show(Invoice $invoice){
        $invoice->load('customer','items.product');
        return view('invoices.show', compact('invoice'));
    }


    public function edit(Invoice $invoice){
        if($invoice->status === 'Paid'){
            return back()->with('error','Cannot edit a paid invoice');
        }
        $customers = \App\Models\Customer::all();
        $products = Product::all();
        $invoice->load('items');
        return view('invoices.edit',
        compact('invoice','customers','products'));
    }


    public function update(StoreInvoiceRequest $request, Invoice $invoice){
        if($invoice->status === 'Paid') return back()->with('error','Cannot edit a paid invoice');
        $data = $request->validated();
        DB::transaction(function() use ($invoice,$data){
            $invoice->update([
                'customer_id' => $data['customer_id'],
                'invoice_date' => $data['invoice_date'],
                'due_date' => $data['due_date'],
            ]);
            // remove existing items and recreate (keeps historic unit_price
            if (isset($data['items'])) $invoice->items()->delete(); // (needed change logic)
            $invoice->items()->delete();
            $subtotal = 0;
            foreach($data['items'] as $it){
                $line = ($it['qty'] * $it['unit_price']);
                if(isset($it['discount']) && $it['discount'] > 0){
                    $line = $line - ($line * ($it['discount'] / 100));
                }
                $subtotal += $line;
                $invoice->items()->create([
                    'product_id' => $it['product_id'],
                    'qty' => $it['qty'],
                    'unit_price' => $it['unit_price'],
                    'discount' => $it['discount'] ?? 0,
                    'subtotal' => $line,
                ]);
            }
            $tax = round($subtotal * (config('invoice.tax_percent')/100), 2);
            $invoice->update(['subtotal'=>$subtotal,'tax'=>$tax,'total'=>round($subtotal+$tax,2)]);
        });
        return redirect()->route('invoices.show', $invoice)->with('success','Invoice updated');
    }


    public function destroy(Invoice $invoice){
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success','Invoice deleted');
    }


    public function send(Invoice $invoice){
        // Example: mark as Sent and (optionally) queue email
        $invoice->update(['status'=>'Sent']);
        return back()->with('success','Invoice sent');
    }
}
