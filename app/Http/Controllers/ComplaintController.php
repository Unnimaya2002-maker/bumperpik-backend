<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Helpers\Helper;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:complaint list')->only('index');
    }

    public function index()
    {
        $complaints = Report::with(['reportable.vendor'])->latest()->get();
        return view('complaints.index', compact('complaints'));
    }

    public function reply(Request $request, Report $complaint)
    {
        $validated = $request->validate([
            'reply' => 'required|string|min:5|max:2000',
        ]);

        $complaint->reply = $validated['reply'];
        $complaint->save();

        Helper::sendMasterNotification($complaint->customer, 'complaint_reply', ['id' => $complaint->id, 'type' => 'complaint_reply']);

        return redirect()->back()->with('success', 'Complaint response sent to customer successfully!');
    }
}
