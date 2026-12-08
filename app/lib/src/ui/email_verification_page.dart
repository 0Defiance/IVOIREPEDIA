import 'package:flutter/material.dart';
import 'package:go_router/go_router.dart';

import '../auth.dart';
import '../theme.dart';
import 'display_settings.dart';
import 'shell.dart';
import 'widgets/page_parts.dart';

/// Confirmation de l'adresse électronique — critère de sortie du Sprint 1.
///
/// Le courriel d'inscription pointe ici avec son jeton : la page le consomme
/// et dit ce qui s'est passé. Sans jeton, la même adresse sert au lecteur
/// connecté pour redemander le lien, sans repasser par la connexion.
class EmailVerificationPage extends StatefulWidget {
  const EmailVerificationPage({this.token, super.key});

  /// Jeton reçu par courriel ; absent quand on vient du menu du compte.
  final String? token;

  @override
  State<EmailVerificationPage> createState() => _EmailVerificationPageState();
}

class _EmailVerificationPageState extends State<EmailVerificationPage> {
  bool _started = false;
  bool _checking = false;
  bool _sending = false;
  String? _error;
  String? _notice;
  String _noticeTitle = 'Adresse confirmée';

  String get _token => (widget.token ?? '').trim();

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();

    if (_started) {
      return;
    }

    _started = true;

    if (_token.isNotEmpty) {
      _verify();
    }
  }

  Future<void> _verify() async {
    setState(() {
      _checking = true;
      _error = null;
    });

    try {
      await AuthScope.of(context).verifyEmail(_token);

      if (!mounted) {
        return;
      }

      setState(() {
        _checking = false;
        _noticeTitle = 'Adresse confirmée';
        _notice = 'Votre adresse est vérifiée : merci.';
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

  Future<void> _resend() async {
    setState(() {
      _sending = true;
      _error = null;
    });

    try {
      final message = await AuthScope.of(context).resendVerification();

      if (!mounted) {
        return;
      }

      setState(() {
        _sending = false;
        _noticeTitle = 'Lien renvoyé';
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
            constraints: const BoxConstraints(maxWidth: 520),
            child: Column(
              key: const Key('email-verify-page'),
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                PageHeader(
                  kicker: 'Votre compte',
                  title: 'Confirmer mon adresse',
                  intro:
                      'Un lien à usage unique part par courriel : il confirme '
                      'que l’adresse est bien la vôtre, sans changer l’accès '
                      'au site.',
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
        children: [
          if (_checking)
            const Padding(
              padding: EdgeInsets.symmetric(vertical: 8),
              child: LinearProgressIndicator(),
            )
          else if (_notice != null)
            _message(
              tone,
              icon: Icons.mark_email_read_outlined,
              title: _noticeTitle,
              text: _notice!,
              key: const Key('email-verify-done'),
            )
          else
            ..._body(tone, store),
          if (_error != null) ...[
            const SizedBox(height: 16),
            Container(
              key: const Key('email-verify-error'),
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

  List<Widget> _body(ToneColors tone, AuthStore store) {
    // Le lien arrive parfois sans session (autre appareil, navigateur vidé) :
    // la confirmation ne demande pas d'être connecté.
    if (_token.isNotEmpty) {
      return [
        Text(
          'Le lien est en cours de vérification…',
          key: const Key('email-verify-status'),
          style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
        ),
      ];
    }

    if (store.user == null) {
      return [
        Text(
          'Connectez-vous pour recevoir un nouveau lien de confirmation.',
          key: const Key('email-verify-status'),
          style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
        ),
        const SizedBox(height: 18),
        FilledButton(
          key: const Key('email-verify-signin'),
          onPressed: () => context.go('/connexion'),
          style: FilledButton.styleFrom(minimumSize: const Size.fromHeight(48)),
          child: const Text('Se connecter'),
        ),
      ];
    }

    if (store.emailVerified) {
      return [
        Text(
          'Votre adresse ${store.user!.email} est déjà confirmée.',
          key: const Key('email-verify-status'),
          style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
        ),
      ];
    }

    return [
      Text(
        'Adresse à confirmer : ${store.user!.email}.',
        key: const Key('email-verify-status'),
        style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
      ),
      const SizedBox(height: 12),
      Text(
        'Le lien est valable 24 heures. Sans courriel après quelques minutes, '
        'regardez les indésirables puis redemandez-en un.',
        style: TextStyle(fontSize: 12.5, height: 1.55, color: tone.muted),
      ),
      const SizedBox(height: 18),
      FilledButton(
        key: const Key('email-verify-resend'),
        onPressed: _sending ? null : _resend,
        style: FilledButton.styleFrom(minimumSize: const Size.fromHeight(48)),
        child: _sending
            ? const SizedBox(
                width: 20,
                height: 20,
                child: CircularProgressIndicator(strokeWidth: 2),
              )
            : const Text('Renvoyer le lien'),
      ),
    ];
  }

  Widget _message(
    ToneColors tone, {
    required IconData icon,
    required String title,
    required String text,
    required Key key,
  }) {
    return Column(
      key: key,
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        Row(
          children: [
            Icon(icon, size: 22, color: IvoireColors.greenDeep),
            const SizedBox(width: 10),
            Expanded(
              child: Text(
                title,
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
          key: const Key('email-verify-status'),
          style: TextStyle(fontSize: 13.5, height: 1.6, color: tone.ink),
        ),
      ],
    );
  }
}
