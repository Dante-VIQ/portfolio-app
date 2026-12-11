<?php

namespace Tests\Feature;

use App\Notifications\NewContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_submission_sends_admin_notification(): void
    {
        Notification::fake();
        config(['portfolio.admin_email' => 'admin@example.com']);

        $response = $this->post(route('contact.store'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'enquiry_type' => 'project',
            'subject' => 'Website project enquiry',
            'message' => 'I would like to discuss building a modern website.',
        ]);

        $response
            ->assertRedirect(route('home'))
            ->assertSessionHas('contact_success');

        Notification::assertSentOnDemand(NewContactMessage::class,
            fn (NewContactMessage $notification, array $channels, object $notifiable) =>
                $channels === ['mail']
                && $notification->contactMessage->subject === 'Website project enquiry'
        );
    }
}
