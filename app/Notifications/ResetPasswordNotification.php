<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    private $token;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    private function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $minutes = config('auth.passwords.users.expire');
        $url = URL::temporarySignedRoute('password.reset', now()->addMinutes($minutes), ['user' => $notifiable->id, 'email' => $notifiable->email, 'token' => $this->token]);

        return (new MailMessage)
                    ->subject('Забравена парола')
                    ->line('Получавате този имейл, защото е получена заявка за рестартиране на паролата за вашия акаунт в MaxAuto24.')
                    ->action('Промяна на парола', $url)
                    ->line('Линкът за промяна на парола ще изтече след '. $minutes . ' минути')
                    ->line('Ако не сте заявявали рестартиране на паролата, не е нужно да правите нищо.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
