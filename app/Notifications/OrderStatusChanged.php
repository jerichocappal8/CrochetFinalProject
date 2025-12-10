<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class OrderStatusChanged extends Notification
{
    use Queueable;

    public function __construct(protected Order $order, protected ?string $oldStatus = null)
    {
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'status' => $this->order->status,
            'status_label' => $this->order->status_label ?? ucfirst($this->order->status),
            'message' => "Your order #{$this->order->id} status changed to {$this->order->status}.",
            'timestamp' => now()->toDateTimeString(),
        ];
    }
}
