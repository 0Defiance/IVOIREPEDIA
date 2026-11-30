import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:ivoirepedia/src/api.dart';
import 'package:ivoirepedia/src/auth.dart';
import 'package:ivoirepedia/src/models/article.dart';
import 'package:ivoirepedia/src/theme.dart';
import 'package:ivoirepedia/src/ui/article_page.dart';
import 'package:ivoirepedia/src/ui/widgets/ivorian_patterns.dart';

import 'support/fake_api.dart';

/// API en mémoire : un article biographique et trois références, dont deux
/// jalons de presse volontairement servis dans le désordre (le plus récent
/// d'abord, comme le fait l'ordre des appels `[n]`).
class _PressApi extends FakeIvoirepediaApi {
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
        {'insert': 'Il dirige le pays de 1960 à 1993.\n'},
      ],
      references: [
        const ArticleReference(
          position: 1,
          title: 'Mort de Félix Houphouët-Boigny',
          publisher: 'AFP',
          kind: 'PRESS',
          publishedOn: null,
          year: 1993,
        ),
        const ArticleReference(
          position: 2,
          title: 'Notice encyclopédique',
          publisher: 'Wikipédia en français',
          kind: 'WEB',
          url: 'https://example.test/notice',
        ),
        ArticleReference(
          position: 3,
          title: 'Le leader du RDA devant la commission',
          publisher: 'Fraternité Matin',
          kind: 'PRESS',
          publishedOn: DateTime(1957, 3, 12),
          year: 1957,
          page: 'p. 3',
          excerpt: 'Le député a défendu la loi-cadre.',
          archiveUrl: 'https://web.archive.org/web/1957/example.test',
        ),
      ],
      press: [
        ArticleReference(
          position: 3,
          title: 'Le leader du RDA devant la commission',
          publisher: 'Fraternité Matin',
          kind: 'PRESS',
          publishedOn: DateTime(1957, 3, 12),
          year: 1957,
          page: 'p. 3',
          excerpt: 'Le député a défendu la loi-cadre.',
          archiveUrl: 'https://web.archive.org/web/1957/example.test',
        ),
        const ArticleReference(
          position: 1,
          title: 'Mort de Félix Houphouët-Boigny',
          publisher: 'AFP',
          kind: 'PRESS',
          year: 1993,
        ),
      ],
    );
  }
}

Widget _wrap(Widget child, {FakeIvoirepediaApi? api}) {
  return AuthScope(
    store: AuthStore(),
    child: ApiScope(
      api: api ?? _PressApi(),
      child: MaterialApp(theme: buildIvoireTheme(), home: child),
    ),
  );
}

void main() {
  // Pas d'animation de fond : `pumpAndSettle` doit pouvoir se stabiliser.
  setUp(() => ivoireMotionEnabled = false);

  testWidgets('la presse forme un parcours séparé, dans l’ordre du temps', (
    tester,
  ) async {
    await tester.pumpWidget(
      _wrap(const ArticlePage(slug: 'felix-houphouet-boigny')),
    );
    await tester.pumpAndSettle();

    // La section existe, avec sa mesure de couverture.
    expect(find.text('Presse'), findsOneWidget);
    expect(find.text('1957 – 1993 · 2 jalons · 2 journaux'), findsOneWidget);

    // Chaque jalon nomme son journal et se date au jour près.
    expect(
      find.textContaining('Fraternité Matin', findRichText: true),
      findsOneWidget,
    );
    expect(
      find.textContaining('12 mars 1957', findRichText: true),
      findsOneWidget,
    );
    expect(
      find.textContaining(
        'Le député a défendu la loi-cadre.',
        findRichText: true,
      ),
      findsOneWidget,
    );
    expect(
      find.textContaining(
        'Archive : https://web.archive.org',
        findRichText: true,
      ),
      findsOneWidget,
    );

    // L'ordre du temps l'emporte sur l'ordre des appels `[n]` : 1957 avant 1993,
    // alors que la référence 1957 porte le numéro 3.
    final older = tester.getTopLeft(
      find.textContaining('Fraternité Matin', findRichText: true),
    );
    final newer = tester.getTopLeft(
      find.textContaining('Mort de Félix Houphouët-Boigny', findRichText: true),
    );
    expect(older.dy, lessThan(newer.dy));

    // La notice encyclopédique reste dans les notes numérotées, pas dans la presse.
    expect(find.text('Notes et références'), findsOneWidget);
    expect(
      find.textContaining('Wikipédia en français', findRichText: true),
      findsOneWidget,
    );
  });

  testWidgets('un article sans presse n’affiche pas de section Presse', (
    tester,
  ) async {
    await tester.pumpWidget(
      _wrap(const ArticlePage(slug: 'notice'), api: _NoPressApi()),
    );
    await tester.pumpAndSettle();

    // Aucun jalon : ni section, ni ligne de couverture.
    expect(find.text('Presse'), findsNothing);
    expect(find.byKey(const ValueKey('press-coverage')), findsNothing);

    // Les documents restent dans les notes numérotées.
    expect(find.text('Notes et références'), findsOneWidget);
  });
}

/// API dont l'article ne porte que des références documentaires : pas de jalon,
/// donc pas de section Presse.
class _NoPressApi extends FakeIvoirepediaApi {
  @override
  Future<ArticleDetail> fetchArticle(String slug) async {
    return ArticleDetail(
      slug: 'notice',
      title: 'Notice',
      summary: 'Un article documentaire, sans presse.',
      typeLabel: 'Article',
      categoryName: 'Histoire',
      categorySlug: 'histoire',
      authorName: 'La rédaction',
      publishedAt: DateTime(2026, 11, 2),
      readingMinutes: 4,
      contentOps: const [
        {'insert': 'Un article dont les sources sont documentaires.\n'},
      ],
      references: const [
        ArticleReference(
          position: 1,
          title: 'Notice encyclopédique',
          publisher: 'Wikipédia en français',
          kind: 'WEB',
          url: 'https://example.test/notice',
        ),
        ArticleReference(
          position: 2,
          title: 'Recensement 2021',
          publisher: 'INS',
          kind: 'REPORT',
          year: 2021,
        ),
      ],
    );
  }
}
