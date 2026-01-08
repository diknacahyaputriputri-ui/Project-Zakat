<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Muzaki;

class NewMuzakiNotification extends Notification
{
    use Queueable;

    public $muzaki;

    public function __construct(Muzaki $muzaki)
    {
        $this->muzaki = $muzaki;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Muzaki Baru',
            'message' => $this->muzaki->nama . ' menunaikan ' . $this->muzaki->jenis_zakat,
            'muzaki_id' => $this->muzaki->id,
            'created_at' => now()->toDateTimeString(),
        ];
    }
}
