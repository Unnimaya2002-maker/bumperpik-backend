<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendFCMRequest;
use Illuminate\Http\Request;
use App\Services\FCMNotificationService;

class NotificationController extends Controller
{
    protected $fcm;

    public function __construct(FCMNotificationService $fcm)
    {
        $this->fcm = $fcm;
    }

    public function send(SendFCMRequest $request)
    {
        if ($request->type === 'topic') {
            $result = $this->fcm->sendToTopic($request->target, $request->title, $request->body);
        } else {
            $result = $this->fcm->sendToDevice($request->target, $request->title, $request->body);
        }

        return response()->json(['success' => true, 'result' => $result]);
    }
}