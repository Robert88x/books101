<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class UserLoggedInNotification extends Notification
{
    use Queueable;

    protected string $ip;
    protected ?string $agent;

    public function __construct(string $ip = 'unknown', ?string $agent = null)
    {
        $this->ip = $ip;
        $this->agent = $agent;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $time = now()->toDayDateTimeString();

        $message = (new MailMessage)
            ->subject('New sign-in to your account')
            ->greeting('Hello ' . ($notifiable->name ?? ''))
            ->line("We detected a sign-in to your account on {$time}.")
            ->line('IP address: ' . $this->ip);

        if ($this->agent) {
            $message->line('Device: ' . $this->agent);
        }

        $message->line('If this was you, no action is required.')
                ->line('If you did not sign in, please reset your password and contact support.');

        return $message;
    }
}
