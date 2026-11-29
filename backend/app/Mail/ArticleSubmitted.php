<?php

namespace App\Mail;

use App\Models\Article;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Un brouillon vient d'être soumis : la file de relecture a quelque chose à lire.
 *
 * Destinataires : les EDITOR et ADMIN en activité, sauf l'auteur de l'action
 * (voir `App\Services\WorkflowNotifier`). Un Mailable plutôt qu'un `Mail::raw` :
 * il se teste avec `Mail::fake()` et son texte vit dans une vue.
 */
class ArticleSubmitted extends Mailable
{
    public function __construct(
        public readonly Article $article,
        public readonly User $actor,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: sprintf('IVOIREPEDIA — « %s » attend une relecture', $this->article->title),
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.article-submitted');
    }
}
