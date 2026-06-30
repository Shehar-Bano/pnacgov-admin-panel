<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MarkedNotification extends Notification
{
    use Queueable ;

    /**
     * Create a new notification instance.
     */
    public $transfer;

    public function __construct($transfer)
    {
        $this->transfer = $transfer;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('New Assessment Marked to You')
                    ->line('A new assessment has been marked to you.')
                    ->line('From Role: ' . optional($this->transfer->fromRole)->name)
                    ->line('Comment: ' . strip_tags($this->transfer->comment))
                    ->action('Notification Action', url('/'))
                    // ->action('View Application', url('/your/view/link/' . $this->transfer->assessment_plan_id))
                    ->line('Thank you.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
