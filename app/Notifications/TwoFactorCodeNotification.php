<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;
use Illuminate\Support\HtmlString;

class TwoFactorCodeNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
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
public function toMail(User $notifiable): MailMessage
{
    return (new MailMessage)
        ->subject('🔐 Your Two-Factor Verification Code')
        ->greeting('Hi ' . $notifiable->name . ',')
        ->line('We received a request to verify your identity. Please use the code below to continue:')
        ->line('Please use the verification code below to complete your login:')
        ->line(new HtmlString('<p style="text-align: center; font-size: 24px; font-weight: bold; margin: 20px 0;">' . $notifiable->two_factor_code . '</p>'))
        ->action('Verify Now', url('verify'))
        ->line('This code will expire in 10 minutes for your security.')
        ->salutation('Thank you for using our application!');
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
