<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GuarantyNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    protected $data;
    public function __construct($data)
    {
        $this->data = $data;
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
            ->subject('Нова заявка за връщане на продукт')
            ->replyTo($this->data['mail'])
            ->greeting('Здравейте,')
            ->line('Има постъпила нова заявка за връщане на закупен продукт.')
            ->line('Причина на връщане: ' . $this->data['reason'])
            ->line('Име на клиента: ' . $this->data['name'])
            ->line('E-mail адрес: ' . $this->data['mail'])
            ->line('Дата на поръчка: ' . $this->data['date'])
            ->line('Номер на поръчка: ' . $this->data['number'])
            ->line('Име на продукта: ' . $this->data['item'])
            ->line('Код на продукта: ' . $this->data['codenumber'])
            ->line('Причина за връщане (описание): ' . $this->data['reason_text']);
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
