<?php

namespace App\Http\Controllers\Marketing;

use App\Domain\Leads\Actions\SubmitContactMessage;
use App\Domain\Leads\Data\SubmitContactMessageData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Marketing\SubmitContactMessageRequest;
use Illuminate\Http\JsonResponse;

class ContactMessageController extends Controller
{
    public function store(
        SubmitContactMessageRequest $request,
        SubmitContactMessage $submitContactMessage,
    ): JsonResponse {
        $submitContactMessage->handle(
            SubmitContactMessageData::fromValidated($request->validated()),
        );

        return response()->json([
            'message' => 'Your message has been received.',
        ], 201);
    }
}
