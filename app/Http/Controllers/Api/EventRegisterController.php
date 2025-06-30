<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRegisterRequest;
use App\Http\Resources\EventRegisterResource;
use App\Models\EventRegister;
use App\Services\EventRegisterService;
use Illuminate\Http\Request;

class EventRegisterController extends Controller
{
    protected $eventRegisterService;

    public function __construct(EventRegisterService $eventRegisterService)
    {
        $this->eventRegisterService = $eventRegisterService;
    }

    public function index()
    {
        $eventRegisters = $this->eventRegisterService->getAllCustomerSpecific();

        return response()->json([
            'code' => 200,
            'message' => 'Event Registers fetched successfully!',
            'data' => EventRegisterResource::collection($eventRegisters),
        ]);
    }

    public function store(StoreEventRegisterRequest $request)
    {
        $event = $this->eventRegisterService->create($request->validated());

        return response()->json([
            'code' => 201,
            'message' => 'Event Registeration created successfully!',
            'data' => new EventRegisterResource($event),
        ], 201);
    }

    public function destroy(Request $request, $id)
    {
        $eventRegister = EventRegister::findOrFail($id);

        $this->eventRegisterService->delete($eventRegister);

        return response()->json([
            'code' => 200,
            'message' => 'Event Registration deleted successfully!',
        ]);
    }
}
