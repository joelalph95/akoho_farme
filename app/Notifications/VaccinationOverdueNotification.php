<?php

namespace App\Notifications;

use App\Models\Vaccination;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VaccinationOverdueNotification extends Notification
{
    public function __construct(public Vaccination $vaccination)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)->subject('Vaccination en retard')->line($this->message());
    }

    public function toArray(object $notifiable): array
    {
        return ['level' => 'warning', 'message' => $this->message(), 'flock_id' => $this->vaccination->flock_id];
    }

    private function message(): string
    {
        $v = $this->vaccination;

        return sprintf(
            'Vaccination « %s » de la bande %s en retard (échéance : %s).',
            $v->vaccine_name, $v->flock->code, $v->due_date->format('d/m/Y')
        );
    }
}
