<?php

namespace App\Mail;

use App\Models\Article;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Un éditeur demande une révision : l'auteur doit savoir quoi corriger.
 *
 * Le commentaire est obligatoire dans le workflow (`request_revision`), il est
 * donc repris tel quel dans le message.
 */
class ArticleRevisionRequested extends Mailable
{
    public function __construct(
        public readonly Article $article,
        public readonly User $actor,
        public readonly string $comment,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: sprintf('IVOIREPEDIA — révision demandée sur « %s »', $this->article->title),
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.article-revision-requested');
    }
}
