<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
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

    public function index(Request $request)
    {
        $events = $this->eventService->getAllVendorSpecific();
        if ($request->filled('search')) {
            $events = $this->eventService->getSearch($events, $request->input('search'));
        }

        return response()->json([
            'code' => 200,
            'message' => 'Events fetched successfully!',
            'data' => EventResource::collection($events),
        ]);
    }

    public function store(StoreEventRequest $request)
    {
        $event = $this->eventService->create($request->validated(), $request->file('banner_image'));
        // Helper::sendMasterNotification(auth('vendor')->user(), 'event_added', ['id' => $event->id, 'type' => 'event_added']);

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
            'data' => new EventResource($event),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $this->eventService->delete($event);

        // Notify admins
        User::role('admin')->get()->each(function ($admin) use ($event) {
            $admin->notify(new VendorEventModified($event, 'deleted'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Event deleted successfully!',
        ]);
    }

    public function customerIndex(Request $request){

        $events = $this->eventService->approvedAll();
        if ($request->filled('search')) {
            $events = $this->eventService->getSearch($events, $request->input('search'));
        }

        return response()->json([
            'code' => 200,
            'message' => 'Event fetched successfully!',
            'data' => EventResource::collection($events),
        ]);
    }

    public function customerCity(Request $request){

        $events = $this->eventService->approvedAllSameCity();
        if ($request->filled('search')) {
            $events = $this->eventService->getSearch($events, $request->input('search'));
        }

        return response()->json([
            'code' => 200,
            'message' => 'Event fetched successfully!',
            'data' => EventResource::collection($events),
        ]);
    }
}
