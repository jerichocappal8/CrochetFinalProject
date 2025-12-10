<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdminSentMessage extends Notification
{
    use Queueable;

    public function __construct(protected $message, protected array $imageUrls = [])
    {
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $orderId = $this->message->order_id ?? null;

        return [
            'order_id'    => $orderId,
            'message_id'  => $this->message->id ?? null,
            'body'        => $this->message->body ?? '',
            'images'      => $this->imageUrls ?? [],
            'message'     => "You have a new message from the store regarding order #{$orderId}.",
            'timestamp'   => $this->message->created_at?->toDateTimeString() ?? now()->toDateTimeString(),

            // 🔴 NEW: canonical URL for this notification
            '_order_url'  => $orderId
                ? route('orders.chat.show', $orderId)
                : null,
        ];
    }
}