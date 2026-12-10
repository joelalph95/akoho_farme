<?php

namespace App\Notifications;

use App\Models\Input;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Canaux : "database" (cloche dans l'application, toujours disponible)
 * et "mail" (en développement MAIL_MAILER=log écrit le mail dans storage/logs).
 */
class CriticalStockNotification extends Notification
{
    public function __construct(public Input $input)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Alerte stock critique : ' . $this->input->name)
            ->line($this->message());
    }

    public function toArray(object $notifiable): array
    {
        return ['level' => 'danger', 'message' => $this->message(), 'input_id' => $this->input->id];
    }

    private function message(): string
    {
        return sprintf(
            'Le stock de « %s » est à %s %s (seuil minimum : %s).',
            $this->input->name, $this->input->quantity_available, $this->input->unit, $this->input->min_threshold
        );
    }
}
