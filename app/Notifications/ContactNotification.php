<?php

namespace App\Notifications;

use App\Models\State;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactNotification extends Notification
{
    use Queueable;

    private $title;
    private $email;
    private $name;
    private $request;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($title, $email, $name, array $request)
    {
        $this->title = $title;
        $this->email = $email;
        $this->name = $name;
        $this->request = $request;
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
        $state = null;
        if ($this->request['state']) {
            $state = State::find($this->request['state']);
        }

        return (new MailMessage)
                    ->from($this->email, $this->name)
                    ->subject($this->title)
                    ->view('mails.contacts', ['title' => $this->title, 'name' => $this->name, 'request' => $this->request, 'state' => $state]);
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
