<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PriceDrop extends Notification
{
    use Queueable;

    public $commodity;
    public $newPrice;

    /**
     * Create a new notification instance.
     */
    public function __construct($commodity, $newPrice)
    {
        $this->commodity = $commodity;
        $this->newPrice = $newPrice;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'commodity_id' => $this->commodity->commodity_id,
            'commodity_name' => $this->commodity->commodity_name,
            'new_price' => $this->newPrice,
            'image' => $this->commodity->image,
            'message' => 'Price dropped for ' . $this->commodity->commodity_name . ' to ' . $this->newPrice . ' EGP!',
        ];
    }
}
