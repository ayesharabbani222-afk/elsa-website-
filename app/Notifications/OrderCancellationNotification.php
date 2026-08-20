<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class OrderCancellationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $order;
    protected $customer;

    public function __construct($order, $customer)
    {
        $this->order    = $order;
        $this->customer = $customer;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'order_number' => $this->order->order_number,
            'user_name'    => $this->customer->name,
            'message'      => "{$this->customer->name} cancelled order #{$this->order->order_number}",
            'type'         => 'order_cancellation',
            'url'          => route('admin.orders.show', $this->order->id),
        ];
    }
}
