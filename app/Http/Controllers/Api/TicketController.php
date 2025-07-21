<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReplyTicketRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketSubmitted;
use App\Services\TicketService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public function index()
    {
        $tickets = $this->ticketService->getAllUserSpecific();

        return response()->json([
            'code' => 200,
            'data' => TicketResource::collection($tickets),
        ]);
    }

    public function store(StoreTicketRequest $request)
    {
        $result = $this->ticketService->create($request->validated());
        $ticket = $result['ticket'];
        $action = $result['action'];

        // Notify all users who have permission to view tickets
        // User::permission('ticket view')->get()->each(function ($admin) use ($ticket, $action) {
        //     $admin->notify(new TicketSubmitted($ticket, $action));
        // });

        return response()->json([
            'code' => 201,
            'message' => 'Support ticket submitted successfully!',
            'data' => new TicketResource($ticket),
        ]);
    }

    public function show($id)
    {
        $user = auth('customer')->user() ?? auth('vendor')->user();

        $ticket = $this->ticketService->find($user, $id);

        // Ensure the user is the sender
        if ($ticket->sender_id !== $user->id || $ticket->sender_type !== get_class($user)) {

            return response()->json([
                'code' => 403,
                'message' => 'Access denied. This ticket does not belong to you.',
            ], 403);
        }

        return response()->json([
            'code' => 200,
            'data' => new TicketResource($ticket),
        ]);
    }

    public function reply(ReplyTicketRequest $request, $id)
    {
        $result = $this->ticketService->reply($request->validated(), $id);
        $ticket = $result['ticket'];
        $action = $result['action'];

        // Notify all users who have permission to view tickets
        // User::permission('ticket view')->get()->each(function ($admin) use ($ticket, $action) {
        //     $admin->notify(new TicketSubmitted($ticket, $action));
        // });

        return response()->json([
            'code' => 201,
            'message' => 'Support ticket submitted successfully!',
            'data' => new TicketResource($ticket),
        ]);
    }
}
