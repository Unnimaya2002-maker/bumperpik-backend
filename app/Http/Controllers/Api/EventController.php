<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Services\EventService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    protected $eventService;

    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
    }

    public function index()
    {
        $events = $this->eventService->getAllVendorSpecific();

        return response()->json([
            'code' => 200,
            'message' => 'Events fetched successfully!',
            'data' => EventResource::collection($events),
        ]);
    }
}
