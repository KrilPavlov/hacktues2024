<?php

namespace App\Notifications;

use App\Models\Discount;
use App\Models\Message;
use Illuminate\Mail\Message as LaravelMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PromocodeNotification extends Notification
{
    use Queueable;
    private $promocode;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Discount $promocode)
    {
        $this->promocode = $promocode;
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
        $times = "1 път";
        if ($this->promocode->max > 1) {
            $times = "" . $this->promocode->max . " пъти";
        }
        $currency = $this->promocode->type == 1 ? 'лв.' : '%';
        $validity = $this->promocode->date ? (' до ' . date('d.m.Y', $this->promocode->date) . 'г.' ) : '.';
        return (new MailMessage)
            ->subject('Промоционален код от ' . env('APP_NAME'))
            ->greeting('Здравейте,')
            ->line('Получавате промоционален код за отстъпка в размер на ' . $this->promocode->value . ' ' . $currency . ' за бъдеща покупка в нашия online магазин.')
            ->line('Може да използвате кода за отстъпка: ' . $times . $validity)
            ->line('Вашият личен промоционален код: ' . $this->promocode->code)
            ->action('Отидете в магазина', url(route('home')));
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
