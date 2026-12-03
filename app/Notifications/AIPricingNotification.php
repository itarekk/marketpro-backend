<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AIPricingNotification extends Notification
{
    use Queueable;

    public string $productName;
    public string $aiData;

    public function __construct(string $product_name, string $aiData)
    {
        $this->productName = $product_name;
        $this->aiData = $aiData;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'AI Pricing Suggestion',
            'product_name' => $this->productName,
            'ai_data' => $this->aiData,
        ];
    }
}
