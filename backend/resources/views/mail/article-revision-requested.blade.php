IVOIREPEDIA — révision demandée

{{ $actor->name }} demande une révision de « {{ $article->title }} ».

Commentaire de relecture :
{{ $comment }}

Reprendre l'article, corriger puis soumettre de nouveau :
  {{ route('admin.articles.show', $article) }}
