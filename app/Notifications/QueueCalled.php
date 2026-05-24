<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Queue;

class QueueCalled extends Notification
{
    use Queueable;

    protected $queueModel;

    public function __construct(Queue $queue)
    {
        $this->queueModel = $queue;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'queue_id' => $this->queueModel->id,
            'queue_number' => $this->queueModel->queue_number,
            'service' => $this->queueModel->service->name ?? null,
            'message' => 'Antrian Anda (No. ' . $this->queueModel->queue_number . ') dipanggil. Silakan menuju loket.',
        ];
    }

    public function toArray($notifiable)
    {
        return $this->toDatabase($notifiable);
    }
}
