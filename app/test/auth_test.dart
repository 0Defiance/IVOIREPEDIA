import 'dart:async';

import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:go_router/go_router.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'package:ivoirepedia/src/app.dart';
import 'package:ivoirepedia/src/auth.dart';
import 'package:ivoirepedia/src/models/account_action.dart';
import 'package:ivoirepedia/src/ui/widgets/ivorian_patterns.dart';

import 'support/fake_home_api.dart';

/// Serveur d'authentification en mémoire : les parcours sont testés sans
/// réseau, avec les mêmes messages que l'API réelle.
class FakeAuthApi implements AuthApi {
  FakeAuthApi() {
    _accounts['awa@example.test'] = 'motdepasse123';
    _names['awa@example.test'] = 'Awa Koné';
    _ids['awa@example.test'] = 'compte-1';
  }

  final Map<String, String> _accounts = {};
  final Map<String, String> _names = {};

  /// Identifiant stable du compte : le serveur en donne un, et il ne change pas
  /// quand l'adresse change (contrairement à ce que ferait `id: email`).
  final Map<String, String> _ids = {};
  int _accountSequence = 1;
  final Map<String, String> _tokens = {};
  final Map<String, String> _resetTokens = {};
  final Set<String> _verified = {};
  final Map<String, String> _changeTokens = {};
  final Map<String, String> _changeOwners = {};
  int _sequence = 0;

  /// Nombre de liens de changement d'adresse demandés depuis le compte.
  int sentEmailChanges = 0;

  static const changeToken = 'jeton-changement-1234567890';

  /// Nombre de liens de confirmation renvoyés depuis le compte.
  int sentVerifications = 0;

  static const verifyToken = 'jeton-verification-1234567890';

  /// Journal du compte, tel que la rédaction l'a écrit dans le panneau.
  final List<AccountActionEntry> accountActionsLog = [];

  /// Nombre de lectures de l'historique : la page ne le demande qu'une fois.
  int accountHistoryReads = 0;

  /// Retient la vérification du jeton tant qu'il n'est pas complété.
  Completer<void>? meGate;

  @override
  Future<List<AccountActionEntry>> accountActions({
    required String token,
  }) async {
    if (!_tokens.containsKey(token)) {
      throw const AuthException('Connectez-vous pour accéder à cet espace.');
    }

    accountHistoryReads++;

    return List.unmodifiable(accountActionsLog);
  }

  /// Dernière adresse pour laquelle un lien a été demandé, connue ou non.
  String? lastResetRequest;

  static const resetToken = 'jeton-reset-1234567890';

  @override
  Future<AuthSession> login({
    required String email,
    required String password,
  }) async {
    if (_accounts[email] != password) {
      throw const AuthException('Adresse ou mot de passe incorrect.');
    }

    return _issue(email);
  }

  @override
  Future<AuthSession> register({
    required String name,
    required String email,
    required String password,
  }) async {
    if (_accounts.containsKey(email)) {
      throw const AuthException('Un compte existe déjà avec cette adresse.');
    }

    _accounts[email] = password;
    _names[email] = name;
    _ids[email] = 'compte-${++_accountSequence}';

    return _issue(email);
  }

  @override
  Future<AuthUser> me(String token) async {
    final email = _tokens[token];

    if (email == null) {
      throw const AuthException('Connectez-vous pour accéder à cet espace.');
    }

    // Retarde la vérification du jeton : reproduit un rétablissement de session
    // qui se termine après le premier rendu de l'écran.
    if (meGate != null) {
      await meGate!.future;
    }

    return _user(email);
  }

  @override
  Future<void> logout(String token) async {
    _tokens.remove(token);
  }

  @override
  Future<String> requestPasswordReset({required String email}) async {
    lastResetRequest = email;

    // Le serveur ne dit jamais si le compte existe : il n'émet un jeton que
    // dans ce cas, mais répond la même phrase dans les deux cas.
    if (_accounts.containsKey(email)) {
      _resetTokens[resetToken] = email;
    }

    return 'Si un compte existe avec cette adresse, un lien vient de lui être envoyé.';
  }

  @override
  Future<String> resetPassword({
    required String email,
    required String token,
    required String password,
  }) async {
    if (_resetTokens[token] != email) {
      throw const AuthException(
        'Ce lien n’est plus valable. Demandez-en un nouveau.',
      );
    }

    _resetTokens.remove(token);
    _accounts[email] = password;

    return 'Votre mot de passe est changé. Vous pouvez vous connecter.';
  }

  @override
  Future<String> sendVerificationEmail({required String token}) async {
    if (!_tokens.containsKey(token)) {
      throw const AuthException('Connectez-vous pour confirmer votre adresse.');
    }

    sentVerifications++;

    return 'Le lien de confirmation part vers votre boîte : vérifiez aussi les indésirables.';
  }

  @override
  Future<AuthUser> verifyEmail({required String token}) async {
    if (token != verifyToken) {
      throw const AuthException(
        'Ce lien de vérification n’est plus valable. Demandez-en un nouveau depuis votre compte.',
      );
    }

    _verified.add('awa@example.test');

    return _user('awa@example.test');
  }

  @override
  Future<String> requestEmailChange({
    required String token,
    required String email,
    required String password,
  }) async {
    final current = _tokens[token];

    if (current == null) {
      throw const AuthException('Connectez-vous pour changer d’adresse.');
    }

    if (_accounts[current] != password) {
      throw const AuthException(
        'Mot de passe incorrect : l’adresse n’a pas été changée.',
      );
    }

    if (_accounts.containsKey(email)) {
      throw const AuthException('Un compte utilise déjà cette adresse.');
    }

    sentEmailChanges++;
    _changeTokens[changeToken] = email;
    _changeOwners[changeToken] = current;

    return 'Un lien de confirmation part vers $email. Votre adresse actuelle '
        'reste en place jusqu’à ce clic.';
  }

  @override
  Future<AuthUser> confirmEmailChange({required String changeToken}) async {
    final email = _changeTokens.remove(changeToken);
    final owner = _changeOwners.remove(changeToken);

    if (email == null || owner == null) {
      throw const AuthException(
        'Ce lien de changement d’adresse n’est plus valable. Demandez-en un nouveau.',
      );
    }

    // Le compte change d'adresse : mot de passe et nom suivent, les sessions
    // déjà ouvertes pointent vers la nouvelle adresse.
    _accounts[email] = _accounts.remove(owner)!;
    _names[email] = _names.remove(owner) ?? 'Lecteur';
    _ids[email] = _ids.remove(owner) ?? 'compte-1';

    // Le serveur marque la nouvelle adresse confirmée : c'est le clic qui
    // la prouve, quel que soit l'état de l'ancienne.
    _verified
      ..remove(owner)
      ..add(email);

    for (final entry in _tokens.entries.toList()) {
      if (entry.value == owner) {
        _tokens[entry.key] = email;
      }
    }

    return _user(email);
  }

  AuthSession _issue(String email) {
    final token = 'jeton-${++_sequence}';
    _tokens[token] = email;

    return AuthSession(user: _user(email), token: token);
  }

  AuthUser _user(String email) => AuthUser(
    id: _ids[email] ?? email,
    name: _names[email] ?? 'Lecteur',
    email: email,
    role: 'READER',
    emailVerified: _verified.contains(email),
  );
}

void main() {
  setUp(() {
    // Pas d'animation de fond : `pumpAndSettle` doit pouvoir se stabiliser.
    ivoireMotionEnabled = false;
    SharedPreferences.setMockInitialValues({});
  });

  /// L'accueil efface la barre du site au sommet : un défilement la fait
  /// revenir, comme le ferait un lecteur avant de se connecter.
  Future<void> revealHeader(WidgetTester tester) async {
    await tester.dragFrom(const Offset(640, 600), const Offset(0, -220));
    await tester.pumpAndSettle();
  }

  Future<void> openSignIn(WidgetTester tester, AuthStore store) async {
    tester.view.devicePixelRatio = 1;
    tester.view.physicalSize = const Size(1280, 1000);
    addTearDown(tester.view.reset);

    await tester.pumpWidget(IvoirepediaApp(api: FakeApi(), auth: store));
    await tester.pumpAndSettle();

    await revealHeader(tester);
    await tester.tap(find.byKey(const Key('account-signin')));
    await tester.pumpAndSettle();
  }

  testWidgets('la connexion ouvre la session et le bandeau montre le compte', (
    tester,
  ) async {
    final api = FakeAuthApi();
    final store = AuthStore(api: api);
    await openSignIn(tester, store);

    expect(find.byKey(const Key('auth-page')), findsOneWidget);

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();
    await revealHeader(tester);

    // Retour à l'accueil, le compte remplace les liens du bandeau.
    expect(find.byKey(const Key('auth-page')), findsNothing);
    expect(store.signedIn, isTrue);
    expect(store.user?.firstName, 'Awa');
    expect(find.text('Awa'), findsWidgets);

    // Le jeton reste dans le stockage : la session survit au rechargement.
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString(AuthStore.tokenKey);
    expect(token, isNotNull);

    final restored = AuthStore(api: api);
    await restored.restore();
    expect(restored.user?.email, 'awa@example.test');
  });

  testWidgets('la création de compte depuis le bandeau ouvre la session', (
    tester,
  ) async {
    final store = AuthStore(api: FakeAuthApi());
    tester.view.devicePixelRatio = 1;
    tester.view.physicalSize = const Size(1280, 1000);
    addTearDown(tester.view.reset);

    await tester.pumpWidget(IvoirepediaApp(api: FakeApi(), auth: store));
    await tester.pumpAndSettle();

    await revealHeader(tester);
    await tester.tap(find.byKey(const Key('account-signup')));
    await tester.pumpAndSettle();

    expect(find.byKey(const Key('auth-page')), findsOneWidget);

    await tester.enterText(find.byKey(const Key('auth-name')), 'Koffi Yao');
    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'koffi@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'motdepasse123',
    );
    await tester.enterText(
      find.byKey(const Key('auth-confirm')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();
    // Retour à l'accueil : la barre du site s'efface au sommet.
    await revealHeader(tester);

    expect(store.signedIn, isTrue);
    expect(store.user?.email, 'koffi@example.test');
    expect(store.user?.role, 'READER');
    expect(find.text('Koffi'), findsWidgets);
  });

  testWidgets('un mot de passe refusé affiche le message du serveur', (
    tester,
  ) async {
    final store = AuthStore(api: FakeAuthApi());
    await openSignIn(tester, store);

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'mauvais123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    expect(store.signedIn, isFalse);
    expect(find.byKey(const Key('auth-error')), findsOneWidget);
    expect(find.text('Adresse ou mot de passe incorrect.'), findsOneWidget);
  });

  testWidgets('la création de compte refuse neuf caractères de mot de passe', (
    tester,
  ) async {
    final store = AuthStore(api: FakeAuthApi());
    tester.view.devicePixelRatio = 1;
    tester.view.physicalSize = const Size(1280, 1000);
    addTearDown(tester.view.reset);

    await tester.pumpWidget(IvoirepediaApp(api: FakeApi(), auth: store));
    await tester.pumpAndSettle();

    await revealHeader(tester);
    await tester.tap(find.byKey(const Key('account-signup')));
    await tester.pumpAndSettle();

    await tester.enterText(find.byKey(const Key('auth-name')), 'Koffi Yao');
    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'koffi@example.test',
    );
    await tester.enterText(find.byKey(const Key('auth-password')), 'neuf-cars');
    await tester.enterText(find.byKey(const Key('auth-confirm')), 'neuf-cars');
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    // Le formulaire reste sur place, avec la règle annoncée.
    expect(
      find.text('Le mot de passe doit contenir au moins 10 caractères.'),
      findsOneWidget,
    );
    expect(store.signedIn, isFalse);
  });

  testWidgets(
    'le lien « mot de passe oublié » demande un lien sans révéler le compte',
    (tester) async {
      final api = FakeAuthApi();
      final store = AuthStore(api: api);
      await openSignIn(tester, store);

      await tester.tap(find.byKey(const Key('auth-forgot')));
      await tester.pumpAndSettle();

      expect(find.byKey(const Key('reset-page')), findsOneWidget);
      expect(find.byKey(const Key('reset-password')), findsNothing);

      // Une adresse inconnue reçoit exactement la même confirmation.
      await tester.enterText(
        find.byKey(const Key('reset-email')),
        'inconnu@example.test',
      );
      await tester.tap(find.byKey(const Key('reset-submit')));
      await tester.pumpAndSettle();

      expect(api.lastResetRequest, 'inconnu@example.test');
      expect(find.byKey(const Key('reset-done')), findsOneWidget);
      expect(
        find.text(
          'Si un compte existe avec cette adresse, un lien vient de lui être envoyé.',
        ),
        findsOneWidget,
      );
    },
  );

  testWidgets('un lien reçu permet de choisir un nouveau mot de passe', (
    tester,
  ) async {
    final api = FakeAuthApi();
    final store = AuthStore(api: api);
    await openSignIn(tester, store);

    // Un lien n'existe qu'après une demande : le faux serveur l'émet alors.
    await api.requestPasswordReset(email: 'awa@example.test');

    // Le courriel arrive avec le jeton et l'adresse en paramètres.
    GoRouter.of(tester.element(find.byKey(const Key('auth-page')))).go(
      '/mot-de-passe-oublie?token=${FakeAuthApi.resetToken}'
      '&email=awa%40example.test',
    );
    await tester.pumpAndSettle();

    expect(find.byKey(const Key('reset-password')), findsOneWidget);

    await tester.enterText(
      find.byKey(const Key('reset-password')),
      'nouveaumotdepasse',
    );
    await tester.enterText(
      find.byKey(const Key('reset-confirm')),
      'nouveaumotdepasse',
    );
    await tester.tap(find.byKey(const Key('reset-submit')));
    await tester.pumpAndSettle();

    expect(find.byKey(const Key('reset-done')), findsOneWidget);
    expect(store.signedIn, isFalse);

    await tester.tap(find.byKey(const Key('reset-signin')));
    await tester.pumpAndSettle();

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'nouveaumotdepasse',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    expect(store.signedIn, isTrue);
    expect(store.user?.email, 'awa@example.test');
  });

  testWidgets(
    'un lien déjà utilisé affiche le refus et permet d’en redemander',
    (tester) async {
      final store = AuthStore(api: FakeAuthApi());
      await openSignIn(tester, store);

      GoRouter.of(tester.element(find.byKey(const Key('auth-page')))).go(
        '/mot-de-passe-oublie?token=jeton-perime-1234567890'
        '&email=awa%40example.test',
      );
      await tester.pumpAndSettle();

      await tester.enterText(
        find.byKey(const Key('reset-password')),
        'nouveaumotdepasse',
      );
      await tester.enterText(
        find.byKey(const Key('reset-confirm')),
        'nouveaumotdepasse',
      );
      await tester.tap(find.byKey(const Key('reset-submit')));
      await tester.pumpAndSettle();

      expect(find.byKey(const Key('reset-error')), findsOneWidget);
      expect(
        find.text('Ce lien n’est plus valable. Demandez-en un nouveau.'),
        findsOneWidget,
      );

      // Le même écran, sans jeton, redevient la demande de lien.
      await tester.tap(find.byKey(const Key('reset-restart')));
      await tester.pumpAndSettle();

      expect(find.byKey(const Key('reset-password')), findsNothing);
      expect(find.byKey(const Key('reset-email')), findsOneWidget);
    },
  );

  testWidgets('la déconnexion ramène les liens de connexion', (tester) async {
    final store = AuthStore(api: FakeAuthApi());
    await openSignIn(tester, store);

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    // Retour à l'accueil : la barre s'efface au sommet, on la fait revenir.
    await revealHeader(tester);
    await tester.tap(find.byTooltip('Mon compte'));
    await tester.pumpAndSettle();
    // Le menu du compte et la colonne de navigation portent le même libellé :
    // on vise l'entrée du menu déroulant.
    await tester.tap(
      find.descendant(
        of: find.byType(PopupMenuItem<String>),
        matching: find.text('Se déconnecter'),
      ),
    );
    await tester.pumpAndSettle();

    expect(store.signedIn, isFalse);
    expect(find.text('Se connecter'), findsWidgets);
  });

  testWidgets('le menu du compte mène à la confirmation de l’adresse', (
    tester,
  ) async {
    final api = FakeAuthApi();
    final store = AuthStore(api: api);
    await openSignIn(tester, store);

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    // Un compte neuf n'a pas encore confirmé son adresse.
    expect(store.emailVerified, isFalse);

    await revealHeader(tester);
    await tester.tap(find.byTooltip('Mon compte'));
    await tester.pumpAndSettle();

    await tester.tap(
      find.descendant(
        of: find.byType(PopupMenuItem<String>),
        matching: find.text('Confirmer mon adresse'),
      ),
    );
    await tester.pumpAndSettle();

    expect(find.byKey(const Key('email-verify-page')), findsOneWidget);
    expect(find.textContaining('Adresse à confirmer'), findsOneWidget);

    await tester.tap(find.byKey(const Key('email-verify-resend')));
    await tester.pumpAndSettle();

    expect(api.sentVerifications, 1);
    expect(find.textContaining('Le lien de confirmation part'), findsOneWidget);
  });

  testWidgets('le lien du courriel confirme l’adresse du compte', (
    tester,
  ) async {
    final api = FakeAuthApi();
    final store = AuthStore(api: api);
    await openSignIn(tester, store);

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    // Le courriel arrive avec le jeton en paramètre et ouvre cette adresse.
    GoRouter.of(tester.element(find.byType(Scaffold).first))
        .go('/verifier-email?token=${FakeAuthApi.verifyToken}');
    await tester.pumpAndSettle();

    expect(find.byKey(const Key('email-verify-done')), findsOneWidget);
    expect(find.text('Votre adresse est vérifiée : merci.'), findsOneWidget);
    expect(store.emailVerified, isTrue);
  });

  testWidgets('le menu du compte mène au changement d’adresse', (tester) async {
    final api = FakeAuthApi();
    final store = AuthStore(api: api);
    await openSignIn(tester, store);

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    await revealHeader(tester);
    await tester.tap(find.byTooltip('Mon compte'));
    await tester.pumpAndSettle();

    await tester.tap(
      find.descendant(
        of: find.byType(PopupMenuItem<String>),
        matching: find.text('Changer mon adresse'),
      ),
    );
    await tester.pumpAndSettle();

    expect(find.byKey(const Key('email-change-page')), findsOneWidget);

    await tester.enterText(
      find.byKey(const Key('email-change-email')),
      'nouvelle@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('email-change-password')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('email-change-submit')));
    await tester.pumpAndSettle();

    // L'ancienne adresse reste celle du compte tant que le lien n'est pas cliqué.
    expect(api.sentEmailChanges, 1);
    expect(store.user!.email, 'awa@example.test');
    expect(find.byKey(const Key('email-change-done')), findsOneWidget);
    expect(
      find.textContaining('Un lien de confirmation part vers'),
      findsOneWidget,
    );
  });

  testWidgets('le menu du compte ouvre l’historique de mes actions', (
    tester,
  ) async {
    final api = FakeAuthApi();
    api.accountActionsLog.addAll([
      AccountActionEntry(
        type: 'REINSTATED',
        label: 'Compte réactivé',
        actor: 'Awa la responsable',
        createdAt: DateTime(2026, 12, 9),
      ),
      AccountActionEntry(
        type: 'ROLE_CHANGED',
        label: 'Rôle changé',
        detail: 'Rôle : Contributeur → Éditeur.',
        actor: 'Koffi le second',
        createdAt: DateTime(2026, 12, 8),
      ),
    ]);

    final store = AuthStore(api: api);
    await openSignIn(tester, store);

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    await revealHeader(tester);
    await tester.tap(find.byTooltip('Mon compte'));
    await tester.pumpAndSettle();

    await tester.tap(
      find.descendant(
        of: find.byType(PopupMenuItem<String>),
        matching: find.text('Historique de mon compte'),
      ),
    );
    await tester.pumpAndSettle();

    expect(find.byKey(const Key('account-history-page')), findsOneWidget);
    expect(find.byKey(const Key('account-history-list')), findsOneWidget);
    expect(api.accountHistoryReads, 1);

    // Les deux lignes, leur auteur et leur date.
    expect(find.text('Compte réactivé'), findsOneWidget);
    expect(find.text('Rôle changé'), findsOneWidget);
    expect(find.text('Rôle : Contributeur → Éditeur.'), findsOneWidget);
    expect(
      find.text('par Awa la responsable · le 9 décembre 2026'),
      findsOneWidget,
    );
    expect(
      find.text('par Koffi le second · le 8 décembre 2026'),
      findsOneWidget,
    );
  });

  testWidgets('un compte sans action voit un historique vide, sans erreur', (
    tester,
  ) async {
    final api = FakeAuthApi();
    final store = AuthStore(api: api);
    await openSignIn(tester, store);

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    GoRouter.of(tester.element(find.byType(Scaffold).first))
        .go('/mon-compte/historique');
    await tester.pumpAndSettle();

    expect(find.byKey(const Key('account-history-empty')), findsOneWidget);
    expect(find.text('Aucune action sur votre compte'), findsOneWidget);
    expect(find.byKey(const Key('account-history-error')), findsNothing);
  });

  testWidgets('l’historique attend la fin du rétablissement de la session', (
    tester,
  ) async {
    final api = FakeAuthApi();
    final session = await api.login(
      email: 'awa@example.test',
      password: 'motdepasse123',
    );
    api.accountActionsLog.add(
      AccountActionEntry(
        type: 'SUSPENDED',
        label: 'Compte suspendu',
        actor: 'Awa la responsable',
        createdAt: DateTime(2026, 12, 9),
      ),
    );
    api.meGate = Completer<void>();
    SharedPreferences.setMockInitialValues({AuthStore.tokenKey: session.token});

    tester.view.devicePixelRatio = 1;
    tester.view.physicalSize = const Size(1280, 1000);
    addTearDown(tester.view.reset);

    await tester.pumpWidget(
      IvoirepediaApp(
        api: FakeApi(),
        auth: AuthStore(api: api),
      ),
    );
    await tester.pump();

    // La page s'ouvre pendant que le jeton se vérifie : elle attend, au lieu
    // d'annoncer « aucune action ».
    GoRouter.of(tester.element(find.byType(Scaffold).first))
        .go('/mon-compte/historique');
    await tester.pump();
    await tester.pump();

    expect(find.byKey(const Key('account-history-empty')), findsNothing);
    expect(find.byKey(const Key('account-history-list')), findsNothing);

    api.meGate!.complete();
    await tester.pumpAndSettle();

    expect(find.text('Compte suspendu'), findsOneWidget);
    expect(
      find.text('par Awa la responsable · le 9 décembre 2026'),
      findsOneWidget,
    );
  });

  testWidgets('le lien du courriel change l’adresse du compte', (tester) async {
    final api = FakeAuthApi();
    final store = AuthStore(api: api);
    await openSignIn(tester, store);

    await tester.enterText(
      find.byKey(const Key('auth-email')),
      'awa@example.test',
    );
    await tester.enterText(
      find.byKey(const Key('auth-password')),
      'motdepasse123',
    );
    await tester.tap(find.byKey(const Key('auth-submit')));
    await tester.pumpAndSettle();

    await store.requestEmailChange(
      email: 'nouvelle@example.test',
      password: 'motdepasse123',
    );

    GoRouter.of(tester.element(find.byType(Scaffold).first))
        .go('/changer-email?token=${FakeAuthApi.changeToken}');
    await tester.pumpAndSettle();

    expect(find.byKey(const Key('email-change-done')), findsOneWidget);
    expect(store.user!.email, 'nouvelle@example.test');
    expect(store.emailVerified, isTrue);
  });
}
