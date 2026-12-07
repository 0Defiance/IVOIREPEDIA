@extends('admin.layout')

@use('App\Enums\ArticleType')
@use('App\Enums\ReferenceKind')

@php
    $editing = $article->exists;

    $referenceRows = old('references');
    if ($referenceRows === null) {
        $referenceRows = $editing
            ? $article->references->map(fn ($reference) => [
                'title' => $reference->title,
                'authors' => $reference->authors,
                'publisher' => $reference->publisher,
                'kind' => $reference->kind->value,
                'year' => $reference->year,
                'published_on' => $reference->published_on?->toDateString(),
                'page' => $reference->page,
                'url' => $reference->url,
                'archive_url' => $reference->archive_url,
                'excerpt' => $reference->excerpt,
            ])->values()->all()
            : [];
    }
    if ($referenceRows === []) {
        $referenceRows = [[
            'title' => '', 'authors' => '', 'publisher' => '', 'kind' => 'OTHER',
            'year' => '', 'published_on' => '', 'page' => '', 'url' => '',
            'archive_url' => '', 'excerpt' => '',
        ]];
    }

    $infoboxRows = old('infobox');
    if ($infoboxRows === null) {
        // Une valeur peut être une liste (`nationalities`, `occupations`) : la
        // fiche l'affiche jointe par des virgules. La forme d'origine voyage
        // dans `list` pour que l'enregistrement ne l'aplatisse pas.
        $infoboxRows = collect($article->infobox ?? [])
            ->map(fn ($value, $label) => [
                'label' => (string) $label,
                'value' => is_array($value)
                    ? implode(', ', array_map('strval', $value))
                    : (string) $value,
                'list' => is_array($value)
                    ? (string) json_encode(array_values($value), JSON_UNESCAPED_UNICODE)
                    : '',
            ])
            ->values()
            ->all();
    }
    if ($infoboxRows === []) {
        $infoboxRows = [['label' => '', 'value' => '']];
    }

    $chosenTags = array_map('strval', (array) old('tags', $editing ? $article->tags->pluck('id')->all() : []));
@endphp

@section('eyebrow', $editing ? 'Modifier' : 'Nouvel article')
@section('title', $editing ? $article->title : 'Écrire un article')

@section('actions')
    @if ($editing)
        <a class="btn ghost" href="{{ route('admin.articles.show', $article) }}">Retour à la fiche</a>
    @endif
@endsection

@section('content')
    <form method="post"
          action="{{ $editing ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
        @csrf
        @if ($editing)
            @method('put')
            {{-- Version affichée par ce formulaire : le serveur refuse
                 d'écrire si une autre fenêtre a enregistré entre-temps. --}}
            <input type="hidden" name="lock_version" value="{{ old('lock_version', $article->lock_version) }}">
        @endif

        <div class="card">
            <h2>L’essentiel</h2>

            <div class="form-row">
                <label for="title">Titre</label>
                <input id="title" name="title" type="text" value="{{ old('title', $article->title) }}" required maxlength="255">
                @if ($editing)
                    <span class="hint">Adresse : /articles/{{ $article->slug }}</span>
                @endif
            </div>

            <div class="form-row">
                <label for="summary">Résumé</label>
                <textarea id="summary" name="summary" style="min-height:96px;font-family:inherit;font-size:14px"
                          required maxlength="500" placeholder="Deux phrases qui disent de quoi parle l’article.">{{ old('summary', $article->summary) }}</textarea>
                <span class="hint">Il sert de chapô sur le site et de description pour les moteurs de recherche.</span>
            </div>

            <div class="form-row two">
                <div class="form-row" style="margin:0">
                    <label for="category_id">Catégorie</label>
                    <select id="category_id" name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $article->category_id) === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row" style="margin:0">
                    <label for="type">Type</label>
                    <select id="type" name="type" required>
                        @foreach (ArticleType::cases() as $type)
                            <option value="{{ $type->value }}"
                                @selected(old('type', $article->type?->value) === $type->value)>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Corps de l’article</h2>
            <div class="form-row">
                <label for="body">Texte</label>
                <textarea id="body" name="body" required>{{ old('body', $article->editableBody()) }}</textarea>
                <span class="hint">
                    Un paragraphe par bloc, séparés par une ligne vide. Une ligne commençant par « ## » devient un titre de section.
                </span>
            </div>
        </div>

        <div class="card">
            <h2>Infobox</h2>
            <p class="meta" style="margin-top:-6px">
                Les repères chiffrés de la fiche : population, superficie, altitude… Un libellé et une valeur par ligne.
            </p>

            <div id="infobox-rows">
                @foreach ($infoboxRows as $index => $row)
                    <div class="pair-row">
                        <input type="text" name="infobox[{{ $index }}][label]" maxlength="60"
                               value="{{ $row['label'] ?? '' }}" placeholder="Population" aria-label="Libellé">
                        <input type="hidden" name="infobox[{{ $index }}][list]"
                               value="{{ $row['list'] ?? '' }}">
                        <input type="text" name="infobox[{{ $index }}][value]" maxlength="255"
                               value="{{ $row['value'] ?? '' }}" placeholder="8 200 000 habitants" aria-label="Valeur">
                        <button type="button" class="btn ghost small" data-remove-row>Retirer</button>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn ghost small" data-add-row="infobox">Ajouter une ligne</button>
        </div>

        <div class="card">
            <h2>Sources</h2>
            <p class="meta" style="margin-top:-6px">
                Un article ne peut pas être publié sans au moins une source. Elles sont numérotées dans l’ordre saisi.
            </p>

            <div id="references-rows">
                @foreach ($referenceRows as $index => $row)
                    <div class="ref-row">
                        <input type="text" name="references[{{ $index }}][title]" maxlength="255"
                               value="{{ $row['title'] ?? '' }}" placeholder="Titre de la source" aria-label="Titre de la source">
                        <input type="text" name="references[{{ $index }}][authors]" maxlength="255"
                               value="{{ $row['authors'] ?? '' }}" placeholder="Auteurs" aria-label="Auteurs">
                        <input type="text" name="references[{{ $index }}][publisher]" maxlength="255"
                               value="{{ $row['publisher'] ?? '' }}" placeholder="Éditeur ou institution" aria-label="Éditeur">
                        <input type="number" name="references[{{ $index }}][year]" min="1800" max="2100"
                               value="{{ $row['year'] ?? '' }}" placeholder="Année" aria-label="Année">
                        @php($urlErrorId = 'references-'.$index.'-url-error')
                        <div class="ref-url">
                            <input type="url" name="references[{{ $index }}][url]" maxlength="500"
                                   value="{{ $row['url'] ?? '' }}" placeholder="https://…" aria-label="Adresse en ligne"
                                   @if ($errors->has("references.$index.url")) aria-invalid="true" aria-describedby="{{ $urlErrorId }}" @endif>
                            <span class="hint">Une page précise, pas l’accueil d’un site.</span>
                            @error("references.$index.url")
                                <span class="error" id="{{ $urlErrorId }}">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="ref-extra">
                            <select name="references[{{ $index }}][kind]" aria-label="Registre de la source">
                                @foreach (ReferenceKind::labels() as $value => $label)
                                    <option value="{{ $value }}" @selected(($row['kind'] ?? 'OTHER') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @php($dateErrorId = 'references-'.$index.'-published-on-error')
                            <input type="date" name="references[{{ $index }}][published_on]"
                                   value="{{ $row['published_on'] ?? '' }}" aria-label="Date de parution"
                                   @if ($errors->has("references.$index.published_on")) aria-invalid="true" aria-describedby="{{ $dateErrorId }}" @endif>
                            <input type="text" name="references[{{ $index }}][page]" maxlength="20"
                                   value="{{ $row['page'] ?? '' }}" placeholder="p. 12" aria-label="Page">
                            <input type="url" name="references[{{ $index }}][archive_url]" maxlength="500"
                                   value="{{ $row['archive_url'] ?? '' }}" placeholder="Copie archivée (facultatif)" aria-label="Adresse de la copie archivée">
                            <input type="text" name="references[{{ $index }}][excerpt]" maxlength="300"
                                   value="{{ $row['excerpt'] ?? '' }}" placeholder="Courte citation (300 car. au plus)" aria-label="Courte citation">
                            <span class="hint">Presse : le journal va dans « Éditeur », la date exacte et la page ici. L’archive reste facultative.</span>
                            @error("references.$index.published_on")
                                <span class="error" id="{{ $dateErrorId }}">{{ $message }}</span>
                            @enderror
                            @error("references.$index.publisher")
                                <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="button" class="btn ghost small" data-remove-row>Retirer</button>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn ghost small" data-add-row="references">Ajouter une source</button>
        </div>

        <div class="card">
            <h2>Image de couverture</h2>
            <div class="form-row">
                <label for="cover_image_url">Adresse de l’image</label>
                <input id="cover_image_url" name="cover_image_url" type="url"
                       value="{{ old('cover_image_url', $article->cover_image_url) }}" placeholder="https://…">
            </div>
            <div class="form-row two">
                <div class="form-row" style="margin:0">
                    <label for="cover_image_alt">Texte alternatif</label>
                    <input id="cover_image_alt" name="cover_image_alt" type="text"
                           value="{{ old('cover_image_alt', $article->cover_image_alt) }}"
                           placeholder="Décrire l’image pour qui ne la voit pas">
                </div>
                <div class="form-row" style="margin:0">
                    <label for="cover_image_credit">Crédit</label>
                    <input id="cover_image_credit" name="cover_image_credit" type="text"
                           value="{{ old('cover_image_credit', $article->cover_image_credit) }}"
                           placeholder="Photographe, agence">
                </div>
            </div>
            <div class="form-row two">
                <div class="form-row" style="margin:0">
                    <label for="cover_image_license">Licence</label>
                    <input id="cover_image_license" name="cover_image_license" type="text"
                           value="{{ old('cover_image_license', $article->cover_image_license) }}"
                           placeholder="CC BY-SA 4.0, CC0, domaine public…">
                </div>
                <div class="form-row" style="margin:0">
                    <label for="cover_image_source_url">Page source de l’image</label>
                    <input id="cover_image_source_url" name="cover_image_source_url" type="url"
                           value="{{ old('cover_image_source_url', $article->cover_image_source_url) }}"
                           placeholder="https://commons.wikimedia.org/wiki/File:…"
                           @if ($errors->has('cover_image_source_url')) aria-invalid="true" aria-describedby="cover-image-source-url-error" @endif>
                    <span class="hint">Une page précise, pas l’accueil d’un site.</span>
                    @error('cover_image_source_url')
                        <span class="error" id="cover-image-source-url-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Étiquettes</h2>
            @if ($tags->isEmpty())
                <p class="meta">
                    Aucune étiquette n’existe encore.
                    <a href="{{ route('admin.tags.index') }}">Créez-en une</a> si l’article en a besoin.
                </p>
            @else
                @foreach ($tags as $tag)
                    <label class="check">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                               @checked(in_array($tag->id, $chosenTags, true))>
                        {{ $tag->name }}
                    </label>
                @endforeach
            @endif
        </div>

        <div class="actions">
            <button class="btn primary" type="submit">{{ $editing ? 'Enregistrer' : 'Créer le brouillon' }}</button>
            <a class="btn ghost" href="{{ route('admin.articles.index') }}">Annuler</a>
        </div>
    </form>

    <template id="infobox-template">
        <div class="pair-row">
            <input type="text" name="infobox[__INDEX__][label]" maxlength="60" placeholder="Libellé" aria-label="Libellé">
            <input type="text" name="infobox[__INDEX__][value]" maxlength="255" placeholder="Valeur" aria-label="Valeur">
            <button type="button" class="btn ghost small" data-remove-row>Retirer</button>
        </div>
    </template>

    <template id="references-template">
        <div class="ref-row">
            <input type="text" name="references[__INDEX__][title]" maxlength="255" placeholder="Titre de la source" aria-label="Titre de la source">
            <input type="text" name="references[__INDEX__][authors]" maxlength="255" placeholder="Auteurs" aria-label="Auteurs">
            <input type="text" name="references[__INDEX__][publisher]" maxlength="255" placeholder="Éditeur ou institution" aria-label="Éditeur">
            <input type="number" name="references[__INDEX__][year]" min="1800" max="2100" placeholder="Année" aria-label="Année">
            <div class="ref-url">
                <input type="url" name="references[__INDEX__][url]" maxlength="500" placeholder="https://…" aria-label="Adresse en ligne">
                <span class="hint">Une page précise, pas l’accueil d’un site.</span>
            </div>
            <div class="ref-extra">
                <select name="references[__INDEX__][kind]" aria-label="Registre de la source">
                    @foreach (ReferenceKind::labels() as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <input type="date" name="references[__INDEX__][published_on]" aria-label="Date de parution">
                <input type="text" name="references[__INDEX__][page]" maxlength="20" placeholder="p. 12" aria-label="Page">
                <input type="url" name="references[__INDEX__][archive_url]" maxlength="500" placeholder="Copie archivée (facultatif)" aria-label="Adresse de la copie archivée">
                <input type="text" name="references[__INDEX__][excerpt]" maxlength="300" placeholder="Courte citation (300 car. au plus)" aria-label="Courte citation">
                <span class="hint">Presse : le journal va dans « Éditeur », la date exacte et la page ici.</span>
            </div>
            <button type="button" class="btn ghost small" data-remove-row>Retirer</button>
        </div>
    </template>
@endsection

@push('scripts')
    {{-- Fichier servi par la même origine : la CSP bloquante interdit les
         scripts en ligne, et `script-src 'self'` suffit (docs/SECURITE.md). --}}
    <script src="{{ asset('static/admin/article-form.js') }}" defer></script>
@endpush
