<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Alerte de surveillance : un sujet est en panne ou casse répétitivement.
 *
 * Un seul Mailable pour les trois sujets (`App\Support\MonitoringAlerts`
 * décide du titre et des lignes) : le texte reste dans une vue, et
 * `Mail::fake()` le teste comme les autres.
 */
class MonitoringAlert extends Mailable
{
    /**
     * @param  array<int, string>  $lines
     */
    public function __construct(
        public readonly string $title,
        public readonly array $lines,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'IVOIREPEDIA — '.$this->title);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.monitoring-alert');
    }
}
