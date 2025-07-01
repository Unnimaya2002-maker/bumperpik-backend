<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\CustomerEventResource;
use App\Http\Resources\EventDetailsResource;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Models\User;
use App\Notifications\VendorEventModified;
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

    public function store(StoreEventRequest $request)
    {
        $event = $this->eventService->create($request->validated(), $request->file('banner_image'));

        return response()->json([
            'code' => 201,
            'message' => 'Event created successfully!',
            'data' => new EventResource($event),
        ], 201);
    }

    public function update(UpdateEventRequest $request, $id)
    {
        $event = Event::findOrFail($id);

        $event = $this->eventService->update($event, $request->validated(), $request->file('banner_image'));

        User::role('admin')->get()->each(function ($admin) use ($event) {
            $admin->notify(new VendorEventModified($event, 'edited'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Event updated successfully!',
            'data' => new EventResource($event),
        ]);
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);

        return response()->json([
            'code' => 200,
            'message' => 'Event fetched successfully',
            'data' => new EventDetailsResource($event),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $this->eventService->softDelete($event);

        // Notify admins
        User::role('admin')->get()->each(function ($admin) use ($event) {
            $admin->notify(new VendorEventModified($event, 'deleted'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Event soft-deleted successfully!',
        ]);
    }

    public function customerIndex(){

        $events = $this->eventService->getAll();

        return response()->json([
            'code' => 200,
            'message' => 'Events fetched successfully!',
            'data' => CustomerEventResource::collection($events),
        ]);
    }
}