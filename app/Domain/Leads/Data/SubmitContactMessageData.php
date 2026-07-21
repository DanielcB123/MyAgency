<?php

namespace App\Domain\Leads\Data;

use App\Enums\ContactPreference;

final readonly class SubmitContactMessageData
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $subject,
        public ContactPreference $preferredContact,
        public string $message,
    ) {}

    /**
     * @param  array{name: string, email: string, subject?: string|null, preferred_contact: string, message: string}  $data
     */
    public static function fromValidated(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            subject: $data['subject'] ?? null,
            preferredContact: ContactPreference::from($data['preferred_contact']),
            message: $data['message'],
        );
    }
}
