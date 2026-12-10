<?php

namespace App\Notifications;

use App\Models\Flock;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HighMortalityNotification extends Notification
{
    public function __construct(public Flock $flock, public float $rate)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)->subject('Mortalité élevée : bande ' . $this->flock->code)->line($this->message());
    }

    public function toArray(object $notifiable): array
    {
        return ['level' => 'danger', 'message' => $this->message(), 'flock_id' => $this->flock->id];
    }

    private function message(): string
    {
        return sprintf(
            'Bande %s : mortalité cumulée de %s %% (seuil d\'alerte : %s %%).',
            $this->flock->code, number_format($this->rate, 2, ',', ' '), $this->flock->mortality_alert_threshold
        );
    }
}
