import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import '../auth.dart';
import '../models/account_action.dart';
import '../theme.dart';
import 'display_settings.dart';
import 'format.dart';
import 'shell.dart';
import 'widgets/page_parts.dart';

/// Historique du compte du lecteur connecté.
///
/// La rédaction peut changer un rôle, suspendre un compte et le réactiver.
/// Jusqu'ici la personne ne l'apprenait qu'à la connexion ou par courriel ;
/// cette page lui montre le journal complet de son compte, du plus récent au
/// plus ancien, avec l'auteur et la date.
class AccountHistoryPage extends StatefulWidget {
  const AccountHistoryPage({super.key});

  @override
  State<AccountHistoryPage> createState() => _AccountHistoryPageState();
}

class _AccountHistoryPageState extends State<AccountHistoryPage> {
  AuthStore? _store;
  bool _started = false;
  bool _loading = true;
  String? _error;
  List<AccountActionEntry> _actions = const [];

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();

    final store = AuthScope.of(context);

    if (identical(store, _store)) {
      return;
    }

    _store?.removeListener(_onAuthChanged);
    _store = store..addListener(_onAuthChanged);
    _maybeLoad();
  }

  @override
  void dispose() {
    _store?.removeListener(_onAuthChanged);
    super.dispose();
  }

  /// La session se rétablit après le premier rendu : attendre la fin de
  /// [AuthStore.restoring], sinon la page conclut « aucune action » alors que
  /// le jeton est encore en cours de vérification.
  void _onAuthChanged() {
    if (!mounted) {
      return;
    }

    setState(() {});
    _maybeLoad();
  }

  void _maybeLoad() {
    final store = _store;

    if (store == null || _started || store.restoring) {
      return;
    }

    _started = true;
    _load();
  }

  Future<void> _load() async {
    final store = AuthScope.of(context);

    if (store.user == null) {
      setState(() => _loading = false);
      return;
    }

    try {
      final actions = await store.accountActions();

      if (!mounted) {
        return;
      }

      setState(() {
        _loading = false;
        _actions = actions;
      });
    } on AuthException catch (error) {
      if (!mounted) {
        return;
      }

      setState(() {
        _loading = false;
        _error = error.message;
      });
    } catch (_) {
      if (!mounted) {
        return;
      }

      setState(() {
        _loading = false;
        _error = 'L’historique n’a pas pu être chargé. Réessayez.';
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final tone = ToneColors.from(context);
    final store = AuthScope.of(context);

    return SiteShell(
      child: Padding(
        padding: const EdgeInsets.fromLTRB(20, 26, 20, 44),
        child: Center(
          child: ConstrainedBox(
            constraints: const BoxConstraints(maxWidth: 640),
            child: Column(
              key: const Key('account-history-page'),
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                PageHeader(
                  kicker: 'Votre compte',
                  title: 'Historique de mon compte',
                  intro:
                      'Les changements faits par la rédaction sur votre '
                      'compte : rôle, suspension, réactivation. Chaque ligne '
                      'dit qui a agi et quand.',
                ),
                const SizedBox(height: 22),
                _panel(tone, store),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _panel(ToneColors tone, AuthStore store) {
    return Container(
      padding: const EdgeInsets.fromLTRB(18, 18, 18, 20),
      decoration: BoxDecoration(
        color: tone.paper,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: tone.lineSoft),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: _body(tone, store),
      ),
    );
  }

  List<Widget> _body(ToneColors tone, AuthStore store) {
    if (store.user == null) {
      return [
        Text(
          'Connectez-vous pour voir l’historique de votre compte.',
          key: const Key('account-history-status'),
          style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
        ),
        const SizedBox(height: 18),
        FilledButton(
          key: const Key('account-history-signin'),
          onPressed: () => context.go('/connexion'),
          style: FilledButton.styleFrom(minimumSize: const Size.fromHeight(48)),
          child: const Text('Se connecter'),
        ),
      ];
    }

    if (_loading) {
      return const [
        Padding(
          padding: EdgeInsets.symmetric(vertical: 8),
          child: LinearProgressIndicator(key: Key('account-history-loading')),
        ),
      ];
    }

    if (_error != null) {
      return [
        Text(
          _error!,
          key: const Key('account-history-error'),
          style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
        ),
      ];
    }

    if (_actions.isEmpty) {
      return [
        Column(
          key: const Key('account-history-empty'),
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Aucune action sur votre compte',
              style: titleStyle(
                size: 16,
                weight: FontWeight.w600,
                color: tone.ink,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              'La rédaction n’a rien changé depuis l’ouverture du compte. Un '
              'changement de rôle ou une suspension apparaîtrait ici.',
              style: TextStyle(fontSize: 13, height: 1.6, color: tone.muted),
            ),
          ],
        ),
      ];
    }

    return [
      Column(
        key: const Key('account-history-list'),
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          for (var i = 0; i < _actions.length; i++) ...[
            if (i > 0) Divider(height: 22, color: tone.lineSoft),
            _row(tone, _actions[i]),
          ],
        ],
      ),
    ];
  }

  Widget _row(ToneColors tone, AccountActionEntry action) {
    final who = action.actor ?? 'la rédaction';
    final when = action.createdAt;

    return Column(
      key: Key('account-history-${action.type}'),
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          action.label,
          style: titleStyle(size: 15, weight: FontWeight.w600, color: tone.ink),
        ),
        if (action.detail != null && action.detail!.isNotEmpty) ...[
          const SizedBox(height: 4),
          Text(
            action.detail!,
            style: TextStyle(fontSize: 13, height: 1.55, color: tone.ink),
          ),
        ],
        const SizedBox(height: 4),
        Text(
          when == null ? 'par $who' : 'par $who · le ${formatDate(when)}',
          style: TextStyle(fontSize: 12.5, color: tone.muted),
        ),
      ],
    );
  }
}
