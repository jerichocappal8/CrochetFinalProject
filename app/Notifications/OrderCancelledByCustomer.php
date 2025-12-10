<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Order;

class OrderCancelledByCustomer extends Notification
{
    use Queueable;

    protected Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        // use mail and database (optional)
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $order = $this->order;
        $customer = $order->customer ?? null;
        $customerName = $customer->name ?? 'Customer';
        $customerEmail = $customer->email ?? 'N/A';

        return (new MailMessage)
            ->subject("Order #{$order->id} cancelled by customer")
            ->greeting("Hello Admin,")
            ->line("Order #{$order->id} has been cancelled by {$customerName} ({$customerEmail}).")
            ->line("Reason provided: \"{$order->cancellation_reason}\"")
            ->action('View Order', url(route('admin.orders.show', $order->id)))
            ->line('Please review and take action if needed.');
    }
}
