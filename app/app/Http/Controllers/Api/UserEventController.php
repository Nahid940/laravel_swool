<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserEventRequest;
use App\Services\UserEventService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserEventController extends Controller
{
    //

    public function __construct(
        private readonly UserEventService $service
    ) {}

    public function store(StoreUserEventRequest $request): JsonResponse
    {
        $this->service->queue($request->validated());

        return response()->json([
            'status'  => 'queued',
            'message' => 'Your data has been received and will be processed shortly.',
        ], 202);
    }
}
