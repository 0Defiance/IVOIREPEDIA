IVOIREPEDIA — relecture

{{ $actor->name }} a soumis « {{ $article->title }} » à la relecture.
Statut : {{ $article->status->label() }}

Ouvrir la fiche pour prendre en relecture ou demander une révision :
  {{ route('admin.articles.show', $article) }}

Vous recevez ce message parce que votre rôle permet de relire les articles.
