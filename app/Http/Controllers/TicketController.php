<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tickets = Ticket::with('sender')->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'body' => 'required|string',
        ]);

        $ticket = Ticket::findOrFail($validated['ticket_id']);

        if ($ticket->status === 'closed') {
            return back()->withErrors(['message' => 'This ticket is closed and cannot be replied to.']);
        }

        $user = auth()->user();

        $ticket->messages()->create([
            'author_type' => get_class($user),
            'author_id' => $user->id,
            'body' => $validated['body'],
        ]);

        $ticket->update([
            'status' => 'answered',
        ]);

        Helper::sendMasterNotification($ticket->sender, 'mail_to_user', ['id' => $ticket->id, 'type' => 'mail_to_user']);

        return back()->with('success', 'Message sent successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        TicketMessage::findOrFail($id)->delete();
        return back()->with('success', 'Message deleted successfully.');
    }

    public function close(Ticket $ticket)
    {
        if ($ticket->status === 'closed') {
            return back()->with('info', 'Ticket is already closed.');
        }

        $ticket->status = 'closed';
        $ticket->save();

        Helper::sendMasterNotification($ticket->sender, 'ticket_closed', ['id' => $ticket->id, 'type' => 'ticket_closed']);

        return back()->with('success', 'Ticket has been closed.');
    }
}
