<?php

namespace App\Notifications;

use App\Models\OrderEditRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderEditRequestNotification extends Notification
{
    use Queueable;

    /**
     * @var OrderEditRequest
     */
    private $orderEditRequest;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(OrderEditRequest $orderEditRequest)
    {
        $this->orderEditRequest = $orderEditRequest;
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
        return (new MailMessage)
            ->from('sales@maxauto24.com', 'MaxAuto24')
            ->subject('Нова заявка за редакция')
            ->greeting('Привет!')
            ->line('Пусната е заявка за редакция на поръчка '.$this->orderEditRequest->order->number)
            ->line('Съобщение от клиент: '.$this->orderEditRequest->message)
            ->action('Към панела', config('b2b.url').'/admin/orders/'.$this->orderEditRequest->order->id);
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
