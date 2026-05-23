<?php

namespace App\Notifications;

use App\Models\MaterialAllocation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MaterialAllocatedNotification extends Notification
{
    use Queueable;

    public function __construct(public MaterialAllocation $allocation) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Material Allocated – '.$this->allocation->bom_reference_number)
            ->line('Stock has been allocated to your department.')
            ->line('Item: '.$this->allocation->item_code.' – '.$this->allocation->description)
            ->line('Quantity: '.$this->allocation->allocated_quantity)
            ->line('Allocated To: '.$this->allocation->allocated_to)
            ->action('View Allocations', url('/allocations'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'material_allocated',
            'allocation_id' => $this->allocation->id,
            'bom_reference' => $this->allocation->bom_reference_number,
            'item_code' => $this->allocation->item_code,
            'quantity' => $this->allocation->allocated_quantity,
            'allocated_to' => $this->allocation->allocated_to,
            'message' => 'Material allocated: '.$this->allocation->item_code,
        ];
    }
}
