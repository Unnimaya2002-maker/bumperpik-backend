<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Mail\CustomerStatusChanged;
use Illuminate\Support\Facades\Mail;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:customer list')->only('index');
        $this->middleware('can:customer delete')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::latest()->get();
        return view('customers.index', compact('customers'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->back()->with('success', 'Customer deleted successfully!');
    }

    public function statusUpdate(Request $request)
    {
        $customer = Customer::findOrFail($request->customer_id);
        $customer->status = $request->status ? 1 : 0;
        $customer->save();

        if (!empty($customer->email)) {
            Mail::to($customer->email)->send(new CustomerStatusChanged($customer));
        }

        return back()->with('success', 'Customer status updated successfully.');
    }
}
