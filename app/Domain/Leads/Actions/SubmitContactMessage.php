<?php

namespace App\Domain\Leads\Actions;

use App\Domain\Leads\Data\SubmitContactMessageData;
use App\Models\ContactMessage;

final class SubmitContactMessage
{
    public function handle(SubmitContactMessageData $data): ContactMessage
    {
        return ContactMessage::query()->create([
            'name' => $data->name,
            'email' => $data->email,
            'subject' => $data->subject,
            'preferred_contact' => $data->preferredContact,
            'message' => $data->message,
            'is_read' => false,
        ]);
    }
}
