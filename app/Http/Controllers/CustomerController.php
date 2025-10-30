<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Models\Customer;


class CustomerController extends Controller
{
    public function index(){
        $customers = Customer::paginate(10);
        return view('customers.index', compact('customers'));
    }


    public function create(){
        return view('customers.create');
    }


    public function store(StoreCustomerRequest $request){
        Customer::create($request->validated());
        return redirect()->route('customers.index')->with('success','Customer created');
    }


    public function edit(Customer $customer){
        return view('customers.edit', compact('customer'));
    }


    public function update(StoreCustomerRequest $request, Customer $customer){
        $customer->update($request->validated());
        return redirect()->route('customers.index')->with('success','Customer updated');
    }


    public function destroy(Customer $customer){
        $customer->delete();
        return back()->with('success','Customer deleted');
    }
}
