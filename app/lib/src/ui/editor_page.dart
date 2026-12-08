import 'dart:async';

import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import '../api.dart';
import '../auth.dart';
import '../editor_api.dart';
import '../models/category.dart';
import '../theme.dart';
import 'shell.dart';
import 'widgets/page_parts.dart';

/// Remplaçable en test, comme `openSiteTab` : la suite de widgets n'ouvre
/// aucune connexion réseau. Le routeur passe cet objet à l'écran.
EditorApi? editorApiOverride;

/// Éditeur d'article dans l'application (Sprint 2, EF-ART-01).
///
/// Le texte part en paragraphes : le serveur le convertit en Delta Quill
/// (`App\Support\ArticleBody`), le même format que le panneau. L'application
/// n'envoie jamais de HTML.
///
/// Deux façons d'enregistrer : le bouton, et une sauvegarde automatique toutes
/// les 60 s tant que le texte a changé. Le numéro `lock_version` renvoyé par le
/// serveur accompagne l'écriture suivante ; si un autre onglet a enregistré
/// entre-temps, le serveur répond 409 et l'écran le dit au lieu d'écraser.
class EditorPage extends StatefulWidget {
  const EditorPage({this.editorApi, super.key});

  /// Délai de la sauvegarde automatique (CONTEXT Sprint 2).
  static const Duration autosaveEvery = Duration(seconds: 60);

  /// Remplaçable en test : la suite n'ouvre aucune connexion.
  final EditorApi? editorApi;

  @override
  State<EditorPage> createState() => _EditorPageState();
}

class _EditorPageState extends State<EditorPage> {
  final TextEditingController _title = TextEditingController();
  final TextEditingController _summary = TextEditingController();
  final TextEditingController _body = TextEditingController();

  late final EditorApi _api = widget.editorApi ?? HttpEditorApi();

  Timer? _autosave;
  List<Category>? _categories;
  String? _categorySlug;
  Draft? _draft;
  bool _saving = false;
  bool _dirty = false;
  bool _conflict = false;
  String? _notice;
  bool _started = false;

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();

    if (_started) {
      return;
    }

    _started = true;
    _title.addListener(_markDirty);
    _summary.addListener(_markDirty);
    _body.addListener(_markDirty);
    _autosave = Timer.periodic(
      EditorPage.autosaveEvery,
      (_) => _save(silent: true),
    );
    unawaited(_loadCategories());
  }

  @override
  void dispose() {
    _autosave?.cancel();
    _title.dispose();
    _summary.dispose();
    _body.dispose();
    super.dispose();
  }

  void _markDirty() {
    if (!_dirty) {
      setState(() => _dirty = true);
    }
  }

  Future<void> _loadCategories() async {
    try {
      final categories = await ApiScope.of(context).fetchCategories();

      if (!mounted) {
        return;
      }

      // Aucune catégorie présélectionnée : le choix appartient à l'auteur, et
      // l'enregistrement reste bloqué tant qu'il n'a pas tranché.
      setState(() => _categories = categories);
    } on ApiException catch (error) {
      if (mounted) {
        setState(() => _notice = error.message);
      }
    }
  }

  /// Un article déposé (ou plus loin dans le workflow) n'est plus modifiable
  /// depuis l'éditeur : le serveur refuse l'écriture, l'écran le dit aussi.
  bool get _editable =>
      _draft == null ||
      _draft!.status == 'DRAFT' ||
      _draft!.status == 'REVISION_REQUESTED';

  bool get _ready =>
      _categories != null &&
      _categorySlug != null &&
      _editable &&
      !_saving &&
      !_conflict;

  bool get _canSubmit => _draft != null && _editable && !_saving && !_conflict;

  /// Dépose le brouillon pour relecture via la transition `submit` du
  /// workflow : mêmes règles d'auteur, même jalon de version, mêmes courriels
  /// que depuis le panneau.
  Future<void> _submit() async {
    final store = AuthScope.of(context);
    final token = store.token;
    final draft = _draft;

    if (token == null || draft == null) {
      return;
    }

    // Le dépôt porte sur la version enregistrée : on sauve d'abord un texte
    // modifié, sinon les éditeurs reliraient une version plus ancienne.
    if (_dirty) {
      await _save();
    }

    if (!mounted || _dirty || _conflict) {
      return;
    }

    setState(() {
      _saving = true;
      _notice = 'Dépôt pour relecture…';
    });

    try {
      // Le dépôt annonce la version enregistrée : un autre onglet passé
      // entre-temps fait répondre 409 au lieu de déposer un texte périmé.
      final submitted = await _api.submitDraft(
        token: token,
        id: _draft!.id,
        lockVersion: _draft!.lockVersion,
      );

      if (!mounted) {
        return;
      }

      setState(() {
        _draft = submitted;
        _saving = false;
        _notice = 'Déposé pour relecture : les éditeurs sont prévenus.';
      });
    } on ApiException catch (error) {
      if (!mounted) {
        return;
      }

      setState(() {
        _saving = false;
        _notice = error.message;
        _conflict = error.statusCode == 409;
      });
    }
  }

  Future<void> _save({bool silent = false}) async {
    final store = AuthScope.of(context);
    final token = store.token;
    final category = _categorySlug;

    if (token == null || category == null || !_ready) {
      return;
    }

    if (silent && !_dirty) {
      return;
    }

    setState(() {
      _saving = true;
      _notice = silent ? _notice : 'Enregistrement…';
    });

    try {
      final draft = _draft;
      final saved = draft == null
          ? await _api.createDraft(
              token: token,
              title: _title.text.trim(),
              summary: _summary.text.trim(),
              body: _body.text,
              category: category,
            )
          : await _api.updateDraft(
              token: token,
              id: draft.id,
              title: _title.text.trim(),
              summary: _summary.text.trim(),
              body: _body.text,
              category: category,
              lockVersion: draft.lockVersion,
            );

      if (!mounted) {
        return;
      }

      setState(() {
        _draft = saved;
        _dirty = false;
        _saving = false;
        _notice = 'Brouillon enregistré à ${_clock()}';
      });
    } on ApiException catch (error) {
      if (!mounted) {
        return;
      }

      setState(() {
        _saving = false;
        _notice = error.message;
        _conflict = error.statusCode == 409;
      });
    }
  }

  String _clock() {
    final now = DateTime.now();
    final hour = now.hour.toString().padLeft(2, '0');
    final minute = now.minute.toString().padLeft(2, '0');

    return '$hour:$minute';
  }

  @override
  Widget build(BuildContext context) {
    final store = AuthScope.of(context);

    return SiteShell(
      child: PageContainer(
        child: Padding(
          padding: const EdgeInsets.fromLTRB(20, 0, 20, 40),
          child: Column(
            key: const Key('editor-page'),
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const PageHeader(
                kicker: 'RÉDACTION',
                title: 'Écrire un article',
                intro:
                    'Un brouillon se garde tout seul toutes les 60 secondes. '
                    'La soumission à la relecture se fait ensuite depuis le '
                    'panneau éditorial.',
              ),
              const SizedBox(height: 20),
              if (store.user == null)
                _Notice(
                  message:
                      'Connectez-vous pour écrire : un brouillon est '
                      'rattaché à votre compte.',
                  action: 'Se connecter',
                  onPressed: () => context.go('/connexion'),
                )
              else if (!(store.user?.canContribute ?? false))
                const _Notice(
                  message:
                      'Écrire est réservé à l’équipe éditoriale. Demandez le '
                      'statut de contributeur depuis la page Contact.',
                )
              else
                ..._form(store),
            ],
          ),
        ),
      ),
    );
  }

  List<Widget> _form(AuthStore store) {
    final categories = _categories;

    return [
      TextField(
        key: const Key('editor-title'),
        controller: _title,
        readOnly: !_editable,
        textInputAction: TextInputAction.next,
        decoration: const InputDecoration(
          labelText: 'Titre',
          helperText: 'Trois caractères au moins, comme au panneau.',
        ),
      ),
      const SizedBox(height: 16),
      TextField(
        key: const Key('editor-summary'),
        controller: _summary,
        readOnly: !_editable,
        maxLines: 3,
        decoration: const InputDecoration(
          labelText: 'Résumé',
          helperText: 'Il sert de chapô et de description (500 caractères).',
        ),
      ),
      const SizedBox(height: 16),
      if (categories == null)
        const Padding(
          padding: EdgeInsets.symmetric(vertical: 12),
          child: LinearProgressIndicator(),
        )
      else
        Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Catégorie',
              style: TextStyle(
                fontSize: 12.5,
                color: IvoireColors.muted,
                fontWeight: FontWeight.w600,
              ),
            ),
            const SizedBox(height: 8),
            Wrap(
              spacing: 8,
              runSpacing: 8,
              children: [
                for (final category in categories)
                  ChoiceChip(
                    key: Key('editor-category-${category.slug}'),
                    label: Text(category.name),
                    selected: _categorySlug == category.slug,
                    onSelected: (_) =>
                        setState(() => _categorySlug = category.slug),
                  ),
              ],
            ),
            if (_categorySlug == null)
              Padding(
                padding: const EdgeInsets.only(top: 8),
                child: Text(
                  'Choisissez une catégorie pour enregistrer le brouillon.',
                  key: const Key('editor-category-required'),
                  style: const TextStyle(
                    fontSize: 12.5,
                    color: IvoireColors.terracotta,
                  ),
                ),
              ),
          ],
        ),
      const SizedBox(height: 16),
      TextField(
        key: const Key('editor-body'),
        controller: _body,
        readOnly: !_editable,
        minLines: 8,
        maxLines: 20,
        keyboardType: TextInputType.multiline,
        decoration: const InputDecoration(
          labelText: 'Corps de l’article',
          helperText:
              'Une ligne vide sépare deux paragraphes ; « ## » en début de '
              'bloc fait un titre de section.',
          alignLabelWithHint: true,
        ),
      ),
      const SizedBox(height: 20),
      Row(
        children: [
          FilledButton.icon(
            key: const Key('editor-save'),
            onPressed: _ready ? () => _save() : null,
            icon: const Icon(Icons.save_outlined),
            label: Text(_draft == null ? 'Créer le brouillon' : 'Enregistrer'),
          ),
          const SizedBox(width: 16),
          OutlinedButton.icon(
            key: const Key('editor-submit'),
            onPressed: _canSubmit ? _submit : null,
            icon: const Icon(Icons.outbox_outlined),
            label: const Text('Soumettre à la relecture'),
          ),
          const SizedBox(width: 16),
          if (_saving)
            const SizedBox(
              width: 16,
              height: 16,
              child: CircularProgressIndicator(strokeWidth: 2),
            ),
        ],
      ),
      const SizedBox(height: 12),
      Text(
        _notice ??
            (_draft == null
                ? 'Aucun enregistrement pour l’instant.'
                : 'Version ${_draft!.lockVersion} côté serveur.'),
        key: const Key('editor-status'),
        style: TextStyle(
          fontSize: 12.5,
          color: _conflict ? IvoireColors.terracotta : IvoireColors.faint,
        ),
      ),
    ];
  }
}

/// Message plein cadre : connexion requise, rôle insuffisant.
class _Notice extends StatelessWidget {
  const _Notice({required this.message, this.action, this.onPressed});

  final String message;
  final String? action;
  final VoidCallback? onPressed;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: IvoireColors.paper,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: IvoireColors.line),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(message, style: const TextStyle(height: 1.5)),
          if (action != null) ...[
            const SizedBox(height: 12),
            FilledButton(onPressed: onPressed, child: Text(action!)),
          ],
        ],
      ),
    );
  }
}
