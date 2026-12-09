import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:shared_preferences/shared_preferences.dart';

import 'package:ivoirepedia/src/api.dart';
import 'package:ivoirepedia/src/app.dart';
import 'package:ivoirepedia/src/auth.dart';
import 'package:ivoirepedia/src/editor_api.dart';
import 'package:ivoirepedia/src/models/account_action.dart';
import 'package:ivoirepedia/src/ui/editor_page.dart';
import 'package:ivoirepedia/src/ui/widgets/ivorian_patterns.dart';
import 'package:ivoirepedia/src/ui/wiki_actions.dart';

import 'support/fake_home_api.dart';

/// Comptes en mémoire : ces parcours ne demandent que la connexion et le rôle.
class _FakeAuthApi implements AuthApi {
  static const String role = 'CONTRIBUTOR';

  AuthUser get user => AuthUser(
    id: 'compte-1',
    name: 'Awa Koné',
    email: 'awa@example.test',
    role: role,
  );

  @override
  Future<AuthSession> login({
    required String email,
    required String password,
  }) async {
    return AuthSession(user: user, token: 'jeton-de-test');
  }

  @override
  Future<AuthSession> register({
    required String name,
    required String email,
    required String password,
  }) {
    return login(email: email, password: password);
  }

  @override
  Future<AuthUser> me(String token) async => user;

  @override
  Future<void> logout(String token) async {}

  @override
  Future<String> requestPasswordReset({required String email}) async => '';

  @override
  Future<String> resetPassword({
    required String email,
    required String token,
    required String password,
  }) async => '';

  @override
  Future<String> sendVerificationEmail({required String token}) async => '';

  @override
  Future<AuthUser> verifyEmail({required String token}) async => user;

  @override
  Future<String> requestEmailChange({
    required String token,
    required String email,
    required String password,
  }) async => '';

  @override
  Future<AuthUser> confirmEmailChange({required String changeToken}) async =>
      user;

  @override
  Future<List<AccountActionEntry>> accountActions({
    required String token,
  }) async => const [];
}

/// Serveur d'écriture en mémoire : il note ce que l'écran envoie et peut
/// répondre 409 pour éprouver le conflit d'édition.
class _RecordingEditor implements EditorApi {
  int creates = 0;
  int updates = 0;
  int submits = 0;
  String? lastTitle;
  String? lastCategory;
  String? lastToken;
  int? lastLock;
  int? lastSubmitLock;

  /// Version que le serveur renvoie à la création : les cas qui vérifient le
  /// dépôt s'en servent pour distinguer la version annoncée d'un zéro.
  int createLock = 0;

  bool conflictOnUpdate = false;

  @override
  Future<Draft> createDraft({
    required String token,
    required String title,
    required String summary,
    required String body,
    required String category,
  }) async {
    creates++;
    lastTitle = title;
    lastCategory = category;
    lastToken = token;

    return Draft(
      id: 'brouillon-1',
      slug: 'le-pont-de-bondoukou',
      status: 'DRAFT',
      lockVersion: createLock,
    );
  }

  @override
  Future<Draft> submitDraft({
    required String token,
    required String id,
    required int lockVersion,
  }) async {
    submits++;
    lastToken = token;
    lastSubmitLock = lockVersion;

    return Draft(
      id: id,
      slug: 'le-pont-de-bondoukou',
      status: 'SUBMITTED',
      lockVersion: lockVersion + 1,
    );
  }

  @override
  Future<Draft> updateDraft({
    required String token,
    required String id,
    required String title,
    required String summary,
    required String body,
    required String category,
    required int lockVersion,
  }) async {
    updates++;
    lastTitle = title;
    lastLock = lockVersion;

    if (conflictOnUpdate) {
      throw const ApiException(
        'Cet article a été modifié ailleurs. Rechargez-le avant d’enregistrer.',
        statusCode: 409,
      );
    }

    return Draft(
      id: id,
      slug: 'le-pont-de-bondoukou',
      status: 'DRAFT',
      lockVersion: lockVersion + 1,
    );
  }
}

void useWideScreen(WidgetTester tester) {
  tester.view.devicePixelRatio = 1;
  tester.view.physicalSize = const Size(1280, 1200);
  addTearDown(tester.view.reset);
}

Future<void> openEditor(WidgetTester tester) async {
  final store = AuthStore(api: _FakeAuthApi());
  await store.signIn(email: 'awa@example.test', password: 'motdepasse123');

  await tester.pumpWidget(IvoirepediaApp(api: FakeApi(), auth: store));
  await tester.pumpAndSettle();

  final entry = find.text('Créer un article').first;
  await tester.ensureVisible(entry);
  await tester.pumpAndSettle();
  await tester.tap(entry);
  await tester.pumpAndSettle();
}

/// Choisit une catégorie : rien n'est présélectionné, et sans choix
/// l'enregistrement reste bloqué.
Future<void> selectCategory(WidgetTester tester, String slug) async {
  await tester.tap(find.byKey(Key('editor-category-$slug')));
  await tester.pumpAndSettle();
}

Future<void> fillDraft(WidgetTester tester) async {
  await tester.enterText(
    find.byKey(const Key('editor-title')),
    'Le pont de Bondoukou',
  );
  await tester.enterText(
    find.byKey(const Key('editor-summary')),
    'Un ouvrage qui relie deux rives et deux histoires.',
  );
  await tester.enterText(
    find.byKey(const Key('editor-body')),
    'Premier paragraphe du brouillon, écrit depuis l’application.',
  );
  await tester.pumpAndSettle();
}

void main() {
  late _RecordingEditor server;

  setUp(() {
    SharedPreferences.setMockInitialValues({});
    ivoireMotionEnabled = false;
    server = _RecordingEditor();
    editorApiOverride = server;
  });

  tearDown(() {
    editorApiOverride = null;
    openSiteTab = openSiteInSameTab;
  });

  testWidgets(
    '« Créer un article » mène à l’éditeur et enregistre le brouillon',
    (tester) async {
      useWideScreen(tester);

      await openEditor(tester);
      expect(find.byKey(const Key('editor-page')), findsOneWidget);

      await fillDraft(tester);

      // Rien n'est présélectionné : le bouton reste inactif et l'écran demande
      // une catégorie.
      expect(
        tester
            .widget<FilledButton>(find.byKey(const Key('editor-save')))
            .onPressed,
        isNull,
      );
      expect(find.byKey(const Key('editor-category-required')), findsOneWidget);

      await selectCategory(tester, 'histoire');
      expect(find.byKey(const Key('editor-category-required')), findsNothing);

      await tester.tap(find.byKey(const Key('editor-save')));
      await tester.pumpAndSettle();

      expect(server.creates, 1);
      expect(server.lastTitle, 'Le pont de Bondoukou');
      expect(server.lastCategory, 'histoire');
      expect(server.lastToken, 'jeton-de-test');

      final status = tester.widget<Text>(
        find.byKey(const Key('editor-status')),
      );
      expect(status.data, contains('enregistré à'));
    },
  );

  testWidgets('la sauvegarde automatique reprend le texte modifié', (
    tester,
  ) async {
    useWideScreen(tester);

    await openEditor(tester);
    await fillDraft(tester);
    await selectCategory(tester, 'histoire');
    await tester.tap(find.byKey(const Key('editor-save')));
    await tester.pumpAndSettle();

    expect(server.creates, 1);
    expect(server.updates, 0);

    // Le texte change : au bout de 60 s, l'écran enregistre seul, avec la
    // version que le serveur vient de renvoyer.
    await tester.enterText(
      find.byKey(const Key('editor-title')),
      'Le pont de Bondoukou, revisite',
    );
    await tester.pump(EditorPage.autosaveEvery);
    await tester.pumpAndSettle();

    expect(server.updates, 1);
    expect(server.lastLock, 0);
    expect(server.lastTitle, 'Le pont de Bondoukou, revisite');
  });

  testWidgets('« Soumettre à la relecture » dépose le brouillon enregistré', (
    tester,
  ) async {
    useWideScreen(tester);

    await openEditor(tester);
    await fillDraft(tester);
    await selectCategory(tester, 'histoire');
    await tester.tap(find.byKey(const Key('editor-save')));
    await tester.pumpAndSettle();

    expect(server.submits, 0);

    final submit = find.byKey(const Key('editor-submit'));
    await tester.ensureVisible(submit);
    await tester.pumpAndSettle();
    await tester.tap(submit);
    await tester.pumpAndSettle();

    expect(server.submits, 1);
    expect(server.lastToken, 'jeton-de-test');

    final status = tester.widget<Text>(find.byKey(const Key('editor-status')));
    expect(status.data, contains('Déposé pour relecture'));

    // Une fois déposé, l'écran n'écrit plus : le serveur refuse aussi.
    expect(
      tester
          .widget<FilledButton>(find.byKey(const Key('editor-save')))
          .onPressed,
      isNull,
    );
    expect(
      tester
          .widget<OutlinedButton>(find.byKey(const Key('editor-submit')))
          .onPressed,
      isNull,
    );
  });

  testWidgets('le dépôt annonce la version que le serveur a renvoyée', (
    tester,
  ) async {
    useWideScreen(tester);

    // La fiche revient en version 4 : c'est ce numéro que le dépôt doit
    // annoncer, sinon les éditeurs relisent un texte antérieur.
    server.createLock = 4;

    await openEditor(tester);
    await fillDraft(tester);
    await selectCategory(tester, 'histoire');
    await tester.tap(find.byKey(const Key('editor-save')));
    await tester.pumpAndSettle();

    final submit = find.byKey(const Key('editor-submit'));
    await tester.ensureVisible(submit);
    await tester.pumpAndSettle();
    await tester.tap(submit);
    await tester.pumpAndSettle();

    expect(server.submits, 1);
    expect(server.lastSubmitLock, 4);
  });

  testWidgets('un conflit d’édition est affiché, sans écraser', (tester) async {
    useWideScreen(tester);

    await openEditor(tester);
    await fillDraft(tester);
    await selectCategory(tester, 'histoire');
    await tester.tap(find.byKey(const Key('editor-save')));
    await tester.pumpAndSettle();

    server.conflictOnUpdate = true;

    await tester.enterText(
      find.byKey(const Key('editor-title')),
      'Écrasement silencieux',
    );
    await tester.tap(find.byKey(const Key('editor-save')));
    await tester.pumpAndSettle();

    expect(server.updates, 1);

    final status = tester.widget<Text>(find.byKey(const Key('editor-status')));
    expect(status.data, contains('modifié ailleurs'));
  });
}
