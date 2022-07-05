<?php

namespace App\Notifications\B2B;

use App\Models\RegisterRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegisterNotification extends Notification
{
    use Queueable;

    /**
     * @var RegisterRequest
     */
    private $registerRequest;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(RegisterRequest $registerRequest)
    {
        $this->registerRequest = $registerRequest;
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
        $name = config('b2b.name');
        $slogan = config('b2b.slogan');
        $phone = config('b2b.phone');
        $email = config('b2b.email');
        $regRequest = $this->registerRequest;

        return (new MailMessage)
            ->subject('test')
            ->from('test@test.com')
            ->view('mails.b2b.new-registration', compact("name", "slogan", "phone", "email", "regRequest"));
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
