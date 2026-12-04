import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:ivoirepedia/src/api.dart';
import 'package:ivoirepedia/src/article_export.dart';
import 'package:ivoirepedia/src/auth.dart';
import 'package:ivoirepedia/src/models/article.dart';
import 'package:ivoirepedia/src/models/category.dart';
import 'package:ivoirepedia/src/models/history.dart';
import 'package:ivoirepedia/src/models/statistics.dart';

import 'support/statistics_fixture.dart';

import 'package:ivoirepedia/src/theme.dart';
import 'package:ivoirepedia/src/ui/widgets/ivorian_patterns.dart';
import 'package:go_router/go_router.dart';

import 'package:ivoirepedia/src/ui/article_page.dart';
import 'package:ivoirepedia/src/ui/widgets/delta_content.dart';
import 'package:ivoirepedia/src/ui/widgets/infobox_table.dart';

import 'support/fake_api.dart';

class _ArticleApi extends FakeIvoirepediaApi {
  @override
  Future<List<Category>> fetchCategories() async => const [];

  @override
  Future<PagedArticles> fetchArticles({
    String? category,
    String? tag,
    String? query,
    List<String>? slugs,
    int page = 1,
    int limit = 12,
  }) async => const PagedArticles(items: [], page: 1, limit: 12, total: 0);

  @override
  Future<PagedArticles> search(
    String query, {
    int page = 1,
    int limit = 12,
  }) async => const PagedArticles(items: [], page: 1, limit: 12, total: 0);

  @override
  Future<StatisticsSnapshot> fetchStatistics() async => statisticsFixture();

  @override
  Future<List<HistoryStory>> fetchHistory() async => const [];

  @override
  Future<ArticleDetail> fetchArticle(String slug) async {
    return ArticleDetail(
      slug: 'felix-houphouet-boigny',
      title: 'Félix Houphouët-Boigny',
      summary: 'Médecin et homme d’État ivoirien.',
      typeLabel: 'Biographie',
      categoryName: 'Personnalités',
      categorySlug: 'personnalites',
      authorName: 'La rédaction',
      publishedAt: DateTime(2026, 11, 2),
      readingMinutes: 6,
      contentOps: const [
        {'insert': 'Il est né à N’Gokro, devenu Yamoussoukro.\n'},
        {
          'insert': 'La présidence\n',
          'attributes': {'header': 2},
        },
        {
          'insert': 'Le RDA et la loi-cadre\n',
          'attributes': {'header': 2},
        },
        {'insert': 'Il dirige le pays de 1960 à 1993.\n'},
      ],
      infobox: const {
        'fullName': 'Félix Houphouët-Boigny',
        'birthDate': '1905-10-18',
        'occupations': ['Médecin', 'Homme d’État'],
      },
      tags: const [ArticleTag(name: 'Indépendance', slug: 'independance')],
      references: const [
        ArticleReference(
          position: 1,
          title: 'RGPH 2021',
          year: 2022,
          sourceId: 'abc123def456',
        ),
      ],
    );
  }
}

/// API qui répond 404 : vérifie l'écran d'erreur côté lecture.
class _MissingApi extends _ArticleApi {
  @override
  Future<ArticleDetail> fetchArticle(String slug) async =>
      throw const ApiException(
        'Cette page n’existe pas ou n’est pas publiée.',
        statusCode: 404,
      );
}

/// Contenu où un titre a gardé dans la même opération le paragraphe qui le
/// suit : le sommaire compte deux sections, le compteur doit dire deux.
class _MergedSectionApi extends _ArticleApi {
  @override
  Future<ArticleDetail> fetchArticle(String slug) async {
    final article = await super.fetchArticle(slug);

    return ArticleDetail(
      slug: article.slug,
      title: article.title,
      summary: article.summary,
      typeLabel: article.typeLabel,
      categoryName: article.categoryName,
      categorySlug: article.categorySlug,
      authorName: article.authorName,
      publishedAt: article.publishedAt,
      readingMinutes: article.readingMinutes,
      contentOps: const [
        {'insert': 'Il est né à N’Gokro, devenu Yamoussoukro.\n'},
        {
          'insert': 'La présidence\nIl dirige le pays de 1960 à 1993.\n',
          'attributes': {'header': 2},
        },
        {
          'insert': 'Le RDA et la loi-cadre\nIl fonde le RDA en 1946.\n',
          'attributes': {'header': 2},
        },
      ],
      infobox: article.infobox,
      tags: article.tags,
      references: article.references,
    );
  }
}

Widget _wrap(Widget child, {IvoirepediaApi? api}) {
  return AuthScope(
    store: AuthStore(),
    child: ApiScope(
      api: api ?? _ArticleApi(),
      child: MaterialApp(theme: buildIvoireTheme(), home: child),
    ),
  );
}

void main() {
  // Pas d'animation de fond : `pumpAndSettle` doit pouvoir se stabiliser.
  setUp(() => ivoireMotionEnabled = false);

  testWidgets('la page article affiche titre, infobox, contenu et références', (
    tester,
  ) async {
    await tester.pumpWidget(
      _wrap(const ArticlePage(slug: 'felix-houphouet-boigny')),
    );
    await tester.pumpAndSettle();

    expect(find.text('Félix Houphouët-Boigny'), findsWidgets);
    expect(find.text('Article'), findsOneWidget);
    expect(find.text('Sommaire'), findsOneWidget);
    expect(find.text('La présidence'), findsWidgets);
    expect(find.textContaining('Il dirige le pays'), findsOneWidget);
    expect(find.text('Nom complet'), findsOneWidget);
    expect(find.text('18 octobre 1905'), findsOneWidget);
    expect(find.text('Notes et références'), findsOneWidget);
    expect(
      find.textContaining('RGPH 2021', findRichText: true),
      findsOneWidget,
    );
    expect(find.text('Catégories :'), findsOneWidget);
  });

  testWidgets('la population de l’infobox est groupée même écrite en texte', (
    tester,
  ) async {
    await tester.pumpWidget(
      MaterialApp(
        theme: buildIvoireTheme(),
        home: const Scaffold(
          body: InfoboxTable(
            infobox: {
              'level': 'CITY',
              'population': '7186',
              'areaKm2': '3,945',
            },
            typeLabel: 'Territoire',
            title: 'Le Plateau',
          ),
        ),
      ),
    );

    // Les fiches du panneau envoient la population en texte : elle doit
    // s'afficher groupée comme les nombres, pas telle quelle.
    expect(find.text('7\u202F186 hab.'), findsOneWidget);
    expect(find.text('3,945 km²'), findsOneWidget);
  });

  testWidgets(
    'seuls les titres de section sont mis en forme comme des titres',
    (tester) async {
      await tester.pumpWidget(
        _wrap(const ArticlePage(slug: 'felix-houphouet-boigny')),
      );
      await tester.pumpAndSettle();

      // Le paragraphe qui suit un titre reste un paragraphe : il héritait
      // auparavant des attributs du titre précédent.
      final paragraph = tester.widget<Text>(
        find.text('Il dirige le pays de 1960 à 1993.'),
      );
      expect(paragraph.style?.fontSize, 15.5);
      expect(paragraph.style?.fontWeight, FontWeight.w400);

      final heading = tester.widget<Text>(find.text('La présidence').last);
      expect(heading.style?.fontSize, 21);
      expect(heading.style?.fontWeight, FontWeight.w600);

      // Un lien « modifier » par titre seulement.
      expect(find.text('modifier'), findsNWidgets(2));
    },
  );

  testWidgets('l’article se copie en entier, puis section par section', (
    tester,
  ) async {
    final clipboard = <String>[];
    final messenger = tester.binding.defaultBinaryMessenger;

    messenger.setMockMethodCallHandler(SystemChannels.platform, (call) async {
      if (call.method == 'Clipboard.setData') {
        clipboard.add((call.arguments as Map)['text'] as String);
      }
      return null;
    });
    addTearDown(
      () => messenger.setMockMethodCallHandler(SystemChannels.platform, null),
    );

    await tester.pumpWidget(
      _wrap(const ArticlePage(slug: 'felix-houphouet-boigny')),
    );
    await tester.pumpAndSettle();

    await tester.tap(find.text('Copier l’article'));
    await tester.pumpAndSettle();

    expect(clipboard, hasLength(1));
    expect(clipboard.last, startsWith('Félix Houphouët-Boigny'));
    expect(clipboard.last, contains('Il est né à N’Gokro'));
    expect(clipboard.last, contains('La présidence'));
    expect(clipboard.last, contains('1. RGPH 2021, 2022'));
    expect(
      clipboard.last,
      contains('Catégories : Personnalités, Indépendance'),
    );
    expect(
      clipboard.last,
      contains('$kSiteUrl/articles/felix-houphouet-boigny'),
    );

    // Chaque titre de section offre sa propre copie.
    expect(find.text('copier'), findsNWidgets(2));

    final sectionLink = find.text('copier').last;
    await tester.ensureVisible(sectionLink);
    await tester.pumpAndSettle();
    await tester.tap(sectionLink);
    await tester.pumpAndSettle();

    expect(clipboard, hasLength(2));
    expect(clipboard.last, startsWith('Le RDA et la loi-cadre'));
    expect(clipboard.last, contains('Il dirige le pays de 1960 à 1993.'));
    expect(clipboard.last, isNot(contains('La présidence')));
    expect(
      clipboard.last,
      contains('$kSiteUrl/articles/felix-houphouet-boigny'),
    );
  });

  testWidgets(
    'le bouton copier d’une section confirme, puis reprend sa place',
    (tester) async {
      final messenger = tester.binding.defaultBinaryMessenger;

      messenger.setMockMethodCallHandler(
        SystemChannels.platform,
        (call) async => null,
      );
      addTearDown(
        () => messenger.setMockMethodCallHandler(SystemChannels.platform, null),
      );

      await tester.pumpWidget(
        _wrap(const ArticlePage(slug: 'felix-houphouet-boigny')),
      );
      await tester.pumpAndSettle();

      final button = find.text('copier').last;
      await tester.ensureVisible(button);
      await tester.tap(button);
      await tester.pump();

      // La copie se voit tout de suite : le lien dit ce qu'il vient de faire.
      expect(find.text('copié'), findsOneWidget);
      expect(find.text('copier'), findsOneWidget);

      // Puis la confirmation s'efface d'elle-même, sans quitter la page.
      await tester.pump(const Duration(milliseconds: 1700));
      expect(find.text('copié'), findsNothing);
      expect(find.text('copier'), findsNWidgets(2));
    },
  );

  testWidgets('la page article affiche les statistiques de l’article', (
    tester,
  ) async {
    await tester.pumpWidget(
      _wrap(const ArticlePage(slug: 'felix-houphouet-boigny')),
    );
    await tester.pumpAndSettle();

    String? value(String key) =>
        tester.widget<Text>(find.byKey(ValueKey(key))).data;

    expect(find.text('Statistiques'), findsOneWidget);
    expect(value('stat-mots'), '22');
    expect(value('stat-sections'), '2');
    expect(value('stat-references'), '1');
    expect(value('stat-reading'), '6 min');
    expect(value('stat-published'), '2 novembre 2026');
  });

  testWidgets('le compteur de sections rejoint le sommaire', (tester) async {
    await tester.pumpWidget(
      _wrap(
        const ArticlePage(slug: 'felix-houphouet-boigny'),
        api: _MergedSectionApi(),
      ),
    );
    await tester.pumpAndSettle();

    String? value(String key) =>
        tester.widget<Text>(find.byKey(ValueKey(key))).data;

    // Le sommaire, le corps et le compteur comptent les deux mêmes titres.
    // Avant la correction, le paragraphe qui suit chaque titre passait pour
    // un second titre : quatre en-têtes de section, et « 4 » au compteur.
    expect(find.text('copier'), findsNWidgets(2));
    expect(value('stat-sections'), '2');
  });

  test('le sommaire et le corps découpent les mêmes titres', () {
    final ops = <Map<String, dynamic>>[
      {'insert': 'Chapeau.\n'},
      {
        'insert': 'La présidence\nIl dirige le pays de 1960 à 1993.\n',
        'attributes': {'header': 2},
      },
      {
        'insert': 'Le RDA et la loi-cadre\nIl fonde le RDA en 1946.\n',
        'attributes': {'header': 2},
      },
    ];

    final blocks = articleBlocks(ops);

    expect(articleSections(blocks), [
      'La présidence',
      'Le RDA et la loi-cadre',
    ]);
    expect(deltaSections(ops), articleSections(blocks));
    expect(blocks.map((block) => block.text), [
      'Chapeau.',
      'La présidence',
      'Il dirige le pays de 1960 à 1993.',
      'Le RDA et la loi-cadre',
      'Il fonde le RDA en 1946.',
    ]);
    expect(blocks[2].isHeading, isFalse);
  });

  test('les URL partagées sont propres, sans dièse', () {
    expect(kSiteUrl, 'https://ivoirepedia.alwaysdata.net');
    expect(
      articleUrl('felix-houphouet-boigny'),
      'https://ivoirepedia.alwaysdata.net/articles/felix-houphouet-boigny',
    );
    expect(articleUrl('abidjan'), isNot(contains('#')));
  });

  test('l’article se télécharge aussi en PDF', () async {
    final article = await _ArticleApi().fetchArticle('felix-houphouet-boigny');
    String? savedName;
    Uint8List? savedBytes;

    final name = await downloadArticlePdf(
      article,
      fonts: await ArticlePdfFonts.load(),
      save: (name, bytes) async {
        savedName = name;
        savedBytes = bytes;
      },
    );

    expect(name, 'felix-houphouet-boigny.pdf');
    expect(savedName, 'felix-houphouet-boigny');
    expect(String.fromCharCodes(savedBytes!.take(5)), '%PDF-');
    expect(savedBytes!.length, greaterThan(2000));
  });

  testWidgets('une erreur 404 affiche un message et un retour à l’accueil', (
    tester,
  ) async {
    await tester.pumpWidget(
      _wrap(const ArticlePage(slug: 'inconnu'), api: _MissingApi()),
    );
    await tester.pumpAndSettle();

    expect(find.textContaining('n’existe pas'), findsOneWidget);
    expect(find.text('Retour à la page d’accueil'), findsOneWidget);
  });

  testWidgets('un appel de note ouvre la fiche de la référence', (
    tester,
  ) async {
    final router = GoRouter(
      initialLocation: '/articles/felix-houphouet-boigny',
      routes: [
        GoRoute(
          path: '/articles/:slug',
          builder: (context, state) =>
              const ArticlePage(slug: 'felix-houphouet-boigny'),
        ),
        GoRoute(
          path: '/sources',
          builder: (context, state) => Scaffold(
            body: Text('SOURCE ${state.uri.queryParameters['ref']}'),
          ),
        ),
      ],
    );

    await tester.pumpWidget(
      AuthScope(
        store: AuthStore(),
        child: ApiScope(
          api: _ArticleApi(),
          child: MaterialApp.router(
            theme: buildIvoireTheme(),
            routerConfig: router,
          ),
        ),
      ),
    );
    await tester.pumpAndSettle();

    final link = find.byTooltip(
      'Voir la fiche dans la bibliothèque des sources',
    );
    await tester.ensureVisible(link);
    await tester.pumpAndSettle();
    await tester.tap(link);
    await tester.pumpAndSettle();

    expect(find.text('SOURCE abc123def456'), findsOneWidget);
    expect(tester.takeException(), isNull);
  });

  testWidgets('le partage se trouve en bas de l’article, après le texte', (
    tester,
  ) async {
    await tester.pumpWidget(
      _wrap(const ArticlePage(slug: 'felix-houphouet-boigny')),
    );
    await tester.pumpAndSettle();

    expect(find.text('Partager :'), findsOneWidget);

    final shareTop = tester.getTopLeft(find.text('Partager :')).dy;
    final categoriesTop = tester.getTopLeft(find.text('Catégories :')).dy;

    expect(shareTop, greaterThan(categoriesTop));
  });
}
