<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:faq list')->only('index');
        $this->middleware('can:faq create')->only(['create','store']);
        $this->middleware('can:faq edit')->only(['edit','update']);
        $this->middleware('can:faq delete')->only('destroy');
        $this->middleware('can:faq view')->only('show');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = Faq::latest()->get();
        return view('faqs.index', compact('faqs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('faqs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'nullable|string',
            'for_app' => 'required|in:vendor,customer',
        ]);

        // Convert selected option to booleans
        $isVendor = $request->for_app === 'vendor';
        $isCustomer = $request->for_app === 'customer';

        $faq = Faq::create([
            'question' => $request->question,
            'answer' => $request->answer,
            'is_vendor' => $isVendor,
            'is_customer' => $isCustomer,
        ]);

        return redirect()->route('faqs.index')->with('success', 'FAQ created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $faq = Faq::findOrFail($id);
        return view('faqs.show', compact('faq'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $faq = Faq::findOrFail($id);
        return view('faqs.edit', compact('faq'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'nullable|string',
            'for_app' => 'required|in:vendor,customer',
        ]);

        $faq = Faq::findOrFail($id);
        $faq->update([
            'question' => $request->question,
            'answer' => $request->answer,
            'is_vendor' => $request->for_app === 'vendor',
            'is_customer' => $request->for_app === 'customer',
        ]);

        return redirect()->route('faqs.index')->with('success', 'FAQ updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Faq::findOrFail($id)->delete();
        return redirect()->route('faqs.index')->with('success', 'FAQ deleted successfully.');
    }
}
