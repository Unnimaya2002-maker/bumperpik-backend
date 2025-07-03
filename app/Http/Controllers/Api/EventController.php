<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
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
        $campaign = $this->eventService->create($request->validated(), $request->file('banner_image'));

        return response()->json([
            'code' => 201,
            'message' => 'Events created successfully!',
            'data' => new EventResource($campaign),
        ], 201);
    }
    public function update(UpdateEventRequest $request, $id)
    {
        $campaign = EventResource::findOrFail($id);

        $campaign = $this->eventService->update($campaign, $request->validated(), $request->file('banner_image'));

        User::role('admin')->get()->each(function ($admin) use ($campaign) {
            $admin->notify(new VendorEventModified($campaign, 'edited'));
        });

        return response()->json([
            'code' => 200,
            'message' => 'Campaign updated successfully!',
            'data' => new EventResource($campaign),
        ]);
    }
}
