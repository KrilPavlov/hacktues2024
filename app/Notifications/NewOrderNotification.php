<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var Order
     */
    private $order;
    /**
     * @var false
     */
    private $isToAdmin;
    private $delivery;
    private $deliveryPrice;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Order $order, $delivery, $deliveryPrice, $isToAdmin = false)
    {
        $this->order = $order;
        $this->isToAdmin = $isToAdmin;
        $this->delivery = $delivery;
        $this->deliveryPrice = $deliveryPrice;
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
        if ($this->isToAdmin) {
            return (new MailMessage)
                ->from('sales@maxauto24.com', $this->order->orderUser->getFullName())
                ->subject('Нова поръчка')
                ->view('mails.order', ['order' => $this->order, 'delivery' => $this->delivery, 'deliveryPrice' => $this->deliveryPrice]);
        }

        return (new MailMessage)
            ->from('sales@maxauto24.com', 'MaxAuto24')
            ->subject('Нова поръчка')
            ->view('mails.order', ['order' => $this->order, 'delivery' => $this->delivery, 'deliveryPrice' => $this->deliveryPrice]);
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
