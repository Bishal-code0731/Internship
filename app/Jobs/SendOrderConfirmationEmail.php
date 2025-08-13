<?php

namespace App\Jobs;

use App\Models\Order;
use App\Notifications\OrderConfirmation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendOrderConfirmationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $maxExceptions = 2;
    public $timeout = 60;
    public $backoff = [60, 120];

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function handle()
    {
        try {
            $this->order->user->notify(new OrderConfirmation($this->order));
            Log::info('Order confirmation sent for order #'.$this->order->id);
        } catch (\Exception $e) {
            Log::error('Failed to send order confirmation: '.$e->getMessage());
            $this->fail($e);
        }
    }

    public function tags()
    {
        return ['order-email', 'order:'.$this->order->id];
    }
}