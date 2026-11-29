<?php

namespace App\Mail;

use App\Models\Article;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Un article approuvé vient d'être publié : l'auteur reçoit son adresse publique.
 *
 * C'est le seul message qui sort du panneau : il donne le lien que l'on partage.
 */
class ArticlePublished extends Mailable
{
    public function __construct(
        public readonly Article $article,
        public readonly User $actor,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: sprintf('IVOIREPEDIA — « %s » est en ligne', $this->article->title),
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.article-published');
    }
}
