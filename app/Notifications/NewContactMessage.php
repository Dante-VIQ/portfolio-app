<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactMessage extends Notification
{
    use Queueable;

    public function __construct(
        public ContactMessage $contactMessage
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = $this->contactMessage;

        return (new MailMessage)
            ->subject('New portfolio enquiry: '.$message->subject)
            ->greeting('You have received a new enquiry.')
            ->line('Name: '.$message->name)
            ->line('Email: '.$message->email)
            ->line('Enquiry type: '.ucfirst($message->enquiry_type))
            ->line('Subject: '.$message->subject)
            ->line('Message:')
            ->line($message->message)
            ->action(
                'View enquiry in portfolio inbox',
                route('admin.contact-messages.show', $message)
            )
            ->line('This notification was sent by your portfolio website.');
    }
}
