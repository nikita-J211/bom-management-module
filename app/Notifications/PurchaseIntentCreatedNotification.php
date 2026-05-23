<?php

namespace App\Notifications;

use App\Models\PurchaseIntent;
use App\Models\PurchaseIntentBatch;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PurchaseIntentCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public PurchaseIntent $intent,
        public PurchaseIntentBatch $batch,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Purchase Intent – '.$this->intent->bom_reference_number)
            ->line('A purchase intent was auto-generated from BOM upload.')
            ->line('Batch: '.$this->batch->batch_number)
            ->line('Item: '.$this->intent->item_code.' – '.$this->intent->description)
            ->line('Shortfall: '.$this->intent->shortfall_quantity)
            ->action('View Intents', url('/purchase-intents'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'purchase_intent_created',
            'batch_number' => $this->batch->batch_number,
            'intent_id' => $this->intent->id,
            'bom_reference' => $this->intent->bom_reference_number,
            'item_code' => $this->intent->item_code,
            'shortfall' => $this->intent->shortfall_quantity,
            'message' => 'Purchase intent raised for '.$this->intent->item_code,
        ];
    }
}
