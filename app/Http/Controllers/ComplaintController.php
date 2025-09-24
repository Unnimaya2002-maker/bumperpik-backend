<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:complaint list')->only('index');
    }

    public function index (){

        $complaints = Report::with(['reportable.vendor'])->get();
        return view('complaints.index', compact('complaints'));
    }
}
