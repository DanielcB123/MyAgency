<?php

namespace Tests\Feature\Marketing;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ContactMessageSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_submit_a_contact_message(): void
    {
        $response = $this->postContact([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'subject' => 'A new digital product',
            'preferred_contact' => 'email',
            'message' => 'We need a thoughtful platform for a growing client community.',
        ]);

        $response
            ->assertCreated()
            ->assertExactJson([
                'message' => 'Your message has been received.',
            ]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'subject' => 'A new digital product',
            'preferred_contact' => 'email',
            'is_read' => false,
        ]);
    }

    public function test_contact_submission_requires_safe_validated_input(): void
    {
        $response = $this->postContact([
            'name' => '',
            'email' => 'not-an-email',
            'preferred_contact' => 'carrier-pigeon',
            'message' => 'Too short',
        ]);

        $this->assertSame(422, $response->getStatusCode());
        $response->assertJsonValidationErrors([
            'name',
            'email',
            'preferred_contact',
            'message',
        ]);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_submissions_are_rate_limited(): void
    {
        $payload = [
            'name' => 'Grace Hopper',
            'email' => 'grace@example.com',
            'subject' => null,
            'preferred_contact' => 'email',
            'message' => 'We would like to discuss a new software platform with your team.',
        ];

        foreach (range(1, 5) as $attempt) {
            $this->postContact($payload)
                ->assertCreated();
        }

        $this->postContact($payload)
            ->assertTooManyRequests();
    }

    public function test_contact_submission_requires_a_valid_csrf_token(): void
    {
        $response = $this->postJson(route('contact.store'), [
            'name' => 'Katherine Johnson',
            'email' => 'katherine@example.com',
            'subject' => 'A new website',
            'preferred_contact' => 'email',
            'message' => 'We would like to discuss a new website experience with your team.',
        ]);

        $response->assertStatus(419);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function postContact(array $payload): TestResponse
    {
        $token = 'contact-form-test-token';

        return $this
            ->withSession(['_token' => $token])
            ->postJson(route('contact.store'), $payload, [
                'X-CSRF-TOKEN' => $token,
            ]);
    }
}
