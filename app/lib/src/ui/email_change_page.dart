import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import '../auth.dart';
import '../theme.dart';
import 'display_settings.dart';
import 'shell.dart';
import 'widgets/page_parts.dart';

/// Changement de l'adresse électronique du compte.
///
/// Une faute de frappe rendrait le compte non promotable et sans récupération :
/// la nouvelle adresse est donc prouvée par un lien avant de remplacer
/// l'ancienne, qui reste active jusque-là. Avec un jeton, la page consomme le
/// lien du courriel ; sans jeton, elle sert à demander le changement.
class EmailChangePage extends StatefulWidget {
  const EmailChangePage({this.token, super.key});

  /// Jeton reçu sur la nouvelle adresse ; absent quand on vient du menu.
  final String? token;

  @override
  State<EmailChangePage> createState() => _EmailChangePageState();
}

class _EmailChangePageState extends State<EmailChangePage> {
  final TextEditingController _email = TextEditingController();
  final TextEditingController _password = TextEditingController();

  bool _checking = false;
  bool _sending = false;
  String? _error;
  String? _notice;

  String get _token => (widget.token ?? '').trim();

  @override
  void initState() {
    super.initState();

    if (_token.isNotEmpty) {
      _checking = true;
      WidgetsBinding.instance.addPostFrameCallback((_) => _confirm());
    }
  }

  @override
  void dispose() {
    _email.dispose();
    _password.dispose();
    super.dispose();
  }

  Future<void> _confirm() async {
    setState(() {
      _checking = true;
      _error = null;
    });

    try {
      await AuthScope.of(context).confirmEmailChange(_token);

      if (!mounted) {
        return;
      }

      setState(() {
        _checking = false;
        _notice =
            'Votre nouvelle adresse est confirmée : elle remplace la '
            'précédente.';
      });
    } on AuthException catch (error) {
      if (!mounted) {
        return;
      }

      setState(() {
        _checking = false;
        _error = error.message;
      });
    } catch (_) {
      if (!mounted) {
        return;
      }

      setState(() {
        _checking = false;
        _error = 'La confirmation a échoué. Réessayez dans un instant.';
      });
    }
  }

  Future<void> _submit() async {
    setState(() {
      _sending = true;
      _error = null;
    });

    try {
      final message = await AuthScope.of(context)
          .requestEmailChange(email: _email.text, password: _password.text);

      if (!mounted) {
        return;
      }

      setState(() {
        _sending = false;
        _notice = message;
      });
    } on AuthException catch (error) {
      if (!mounted) {
        return;
      }

      setState(() {
        _sending = false;
        _error = error.message;
      });
    } catch (_) {
      if (!mounted) {
        return;
      }

      setState(() {
        _sending = false;
        _error = 'Le changement n’a pas pu être demandé. Réessayez.';
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final tone = ToneColors.from(context);

    return SiteShell(
      child: Padding(
        padding: const EdgeInsets.fromLTRB(20, 26, 20, 44),
        child: Center(
          child: ConstrainedBox(
            constraints: const BoxConstraints(maxWidth: 520),
            child: Column(
              key: const Key('email-change-page'),
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                PageHeader(
                  kicker: 'Votre compte',
                  title: 'Changer mon adresse',
                  intro:
                      'La nouvelle adresse est confirmée par un lien avant de '
                      'remplacer l’ancienne : une faute de frappe ne peut donc '
                      'pas vous fermer le compte.',
                ),
                const SizedBox(height: 22),
                _panel(tone),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _panel(ToneColors tone) {
    return Container(
      padding: const EdgeInsets.fromLTRB(18, 18, 18, 20),
      decoration: BoxDecoration(
        color: tone.paper,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: tone.lineSoft),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          if (_checking)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 8),
              child: LinearProgressIndicator(),
            )
          else if (_notice != null)
            _message(tone, _notice!)
          else
            ..._body(tone),
          if (_error != null) ...[
            const SizedBox(height: 16),
            Container(
              key: const Key('email-change-error'),
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
              decoration: BoxDecoration(
                color: IvoireColors.highlight,
                borderRadius: BorderRadius.circular(10),
                border: Border.all(
                  color: IvoireColors.terracotta.withValues(alpha: 0.35),
                ),
              ),
              child: Text(
                _error!,
                style: TextStyle(fontSize: 13, height: 1.45, color: tone.ink),
              ),
            ),
          ],
        ],
      ),
    );
  }

  List<Widget> _body(ToneColors tone) {
    final store = AuthScope.of(context);

    if (_token.isNotEmpty) {
      return [
        Text(
          'Le lien est en cours de vérification…',
          key: const Key('email-change-status'),
          style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
        ),
      ];
    }

    if (store.user == null) {
      return [
        Text(
          'Connectez-vous pour changer l’adresse de votre compte.',
          key: const Key('email-change-status'),
          style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
        ),
        const SizedBox(height: 18),
        FilledButton(
          key: const Key('email-change-signin'),
          onPressed: () => context.go('/connexion'),
          style: FilledButton.styleFrom(minimumSize: const Size.fromHeight(48)),
          child: const Text('Se connecter'),
        ),
      ];
    }

    return [
      Text(
        'Adresse actuelle : ${store.user!.email}.',
        key: const Key('email-change-status'),
        style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
      ),
      const SizedBox(height: 16),
      TextField(
        key: const Key('email-change-email'),
        controller: _email,
        keyboardType: TextInputType.emailAddress,
        autofillHints: const [AutofillHints.email],
        decoration: const InputDecoration(labelText: 'Nouvelle adresse'),
      ),
      const SizedBox(height: 12),
      TextField(
        key: const Key('email-change-password'),
        controller: _password,
        obscureText: true,
        decoration: const InputDecoration(labelText: 'Mot de passe du compte'),
      ),
      const SizedBox(height: 18),
      FilledButton(
        key: const Key('email-change-submit'),
        onPressed: _sending ? null : _submit,
        style: FilledButton.styleFrom(minimumSize: const Size.fromHeight(48)),
        child: _sending
            ? const SizedBox(
                width: 20,
                height: 20,
                child: CircularProgressIndicator(strokeWidth: 2),
              )
            : const Text('Envoyer le lien de confirmation'),
      ),
    ];
  }

  Widget _message(ToneColors tone, String text) {
    return Column(
      key: const Key('email-change-done'),
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        Row(
          children: [
            const Icon(
              Icons.mark_email_read_outlined,
              size: 22,
              color: IvoireColors.greenDeep,
            ),
            const SizedBox(width: 10),
            Expanded(
              child: Text(
                'Confirmez la nouvelle adresse',
                style: titleStyle(
                  size: 16,
                  weight: FontWeight.w600,
                  color: tone.ink,
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        Text(
          text,
          key: const Key('email-change-status'),
          style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
        ),
      ],
    );
  }
}
