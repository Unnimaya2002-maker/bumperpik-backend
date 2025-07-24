<?php

namespace App\Http\Controllers;

use App\Models\MasterNotification;
use Illuminate\Http\Request;

class NotificationTemplateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:notifications-templates list')->only('index');
        $this->middleware('can:notifications-templates create')->only(['create','store']);
        $this->middleware('can:notifications-templates edit')->only(['edit','update']);
        $this->middleware('can:notifications-templates delete')->only('destroy');
        $this->middleware('can:notifications-templates view')->only('show');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notifications = MasterNotification::orderBy('type', 'asc')->get();
        return view('notifications-template.index', compact('notifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = MasterNotification::getTypes();
        return view('notifications-template.create', compact('types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|unique:master_notifications,type',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        MasterNotification::create($request->only('type', 'title', 'description'));

        return redirect()->route('notifications-templates.index')->with('success', 'Notification template created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $notification = MasterNotification::findOrFail($id);
        $types = MasterNotification::getTypes();

        return view('notifications-template.edit', compact('notification', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $notification = MasterNotification::findOrFail($id);

        $request->validate([
            'type' => 'required|unique:master_notifications,type,' . $notification->id,
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $notification->update($request->only('type', 'title', 'description'));

        return redirect()->route('notifications-templates.index')->with('success', 'Notification template updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $notification = MasterNotification::findOrFail($id);
        $notification->delete();

        return redirect()->route('notifications-templates.index')->with('success', 'Notification template deleted.');

    }
}
