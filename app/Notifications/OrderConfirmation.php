<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmation extends Notification implements ShouldQueue
{
    use Queueable;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Your Pharmacy Order Confirmation #'.$this->order->id)
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('Thank you for your order!')
                    ->line('Order ID: '.$this->order->id)
                    ->line('Total Amount: $'.number_format($this->order->total, 2))
                    ->line('We will notify you once your order is shipped.')
                    ->action('View Order', url('/orders/'.$this->order->id))
                    ->line('Thank you for using our pharmacy!');
    }
}