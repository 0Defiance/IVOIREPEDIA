/// Article tel qu'affiché dans une liste (`GET /api/v1/articles`).
class ArticleSummary {
  const ArticleSummary({
    required this.slug,
    required this.title,
    required this.summary,
    required this.typeLabel,
    this.categoryName,
    this.categorySlug,
    this.authorName,
    this.publishedAt,
    this.readingMinutes = 1,
    this.coverImageUrl,
    this.coverImageWidth,
    this.coverImageThumbUrl,
    this.coverImageAlt,
    this.coverImageCredit,
    this.coverImageLicense,
    this.coverImageSourceUrl,
  });

  final String slug;
  final String title;
  final String summary;
  final String typeLabel;
  final String? categoryName;
  final String? categorySlug;
  final String? authorName;
  final DateTime? publishedAt;
  final int readingMinutes;
  final String? coverImageUrl;

  /// Largeur d'origine de la photo, en pixels (API `cover_image_width`) :
  /// elle évite de demander une variante plus grande que le fichier.
  final int? coverImageWidth;

  /// Vignette servie par l'API (`cover_image_thumb_url`), qui ne dépasse pas
  /// la largeur d'origine. Nulle quand l'API ne la renseigne pas.
  final String? coverImageThumbUrl;
  final String? coverImageAlt;

  /// Auteur de la photographie, sa licence et la page Commons qui la décrit.
  final String? coverImageCredit;
  final String? coverImageLicense;
  final String? coverImageSourceUrl;

  /// Auteur nettoyé pour la mention affichée sous l'image.
  String? get imageCredit {
    final credit = coverImageCredit?.trim();

    return credit == null || credit.isEmpty ? null : credit;
  }

  factory ArticleSummary.fromJson(Map<String, dynamic> json) {
    final category = json['category'] as Map<String, dynamic>?;
    final author = json['author'] as Map<String, dynamic>?;
    final published = json['published_at'] as String?;

    return ArticleSummary(
      slug: json['slug'] as String,
      title: json['title'] as String,
      summary: json['summary'] as String,
      typeLabel: (json['type_label'] as String?) ?? 'Sujet',
      categoryName: category?['name'] as String?,
      categorySlug: category?['slug'] as String?,
      authorName: author?['name'] as String?,
      publishedAt: published == null ? null : DateTime.tryParse(published),
      readingMinutes: (json['reading_minutes'] as num?)?.toInt() ?? 1,
      coverImageUrl: json['cover_image_url'] as String?,
      coverImageWidth: (json['cover_image_width'] as num?)?.toInt(),
      coverImageThumbUrl: json['cover_image_thumb_url'] as String?,
      coverImageAlt: json['cover_image_alt'] as String?,
      coverImageCredit: json['cover_image_credit'] as String?,
      coverImageLicense: json['cover_image_license'] as String?,
      coverImageSourceUrl: json['cover_image_source_url'] as String?,
    );
  }
}

/// Référence bibliographique numérotée d'un article.
class ArticleReference {
  const ArticleReference({
    required this.position,
    required this.title,
    this.authors,
    this.publisher,
    this.year,
    this.url,
    this.sourceId,
    this.kind = 'OTHER',
    this.publishedOn,
    this.page,
    this.archiveUrl,
    this.excerpt,
  });

  final int position;
  final String title;

  /// Identifiant de la fiche correspondante dans la bibliothèque des sources
  /// (`/sources?ref=…`), fourni par l'API.
  final String? sourceId;
  final String? authors;
  final String? publisher;
  final int? year;
  final String? url;

  /// Registre de la source : `PRESS`, `BOOK`, `REPORT`, `OFFICIAL`,
  /// `ARCHIVE`, `WEB` ou `OTHER` (API, séance 151).
  final String kind;

  /// Date de parution exacte d'un jalon de presse : c'est elle qui fait de la
  /// section Presse un parcours, et non une liste d'années.
  final DateTime? publishedOn;

  /// Page du journal (« p. 12 ») et copie archivée, quand elles existent.
  final String? page;
  final String? archiveUrl;

  /// Courte citation (300 caractères au plus) — jamais un paragraphe recopié.
  final String? excerpt;

  bool get isPress => kind == 'PRESS';

  factory ArticleReference.fromJson(Map<String, dynamic> json) {
    final publishedOn = json['published_on'] as String?;

    return ArticleReference(
      position: (json['position'] as num).toInt(),
      title: json['title'] as String,
      authors: json['authors'] as String?,
      publisher: json['publisher'] as String?,
      year: (json['year'] as num?)?.toInt(),
      url: json['url'] as String?,
      sourceId: json['source_id'] as String?,
      kind: json['kind'] as String? ?? 'OTHER',
      publishedOn: publishedOn == null ? null : DateTime.tryParse(publishedOn),
      page: json['page'] as String?,
      archiveUrl: json['archive_url'] as String?,
      excerpt: json['excerpt'] as String?,
    );
  }
}

/// Article complet (`GET /api/v1/articles/{slug}`).
class ArticleDetail extends ArticleSummary {
  const ArticleDetail({
    required super.slug,
    required super.title,
    required super.summary,
    required super.typeLabel,
    required this.contentOps,
    this.infobox,
    this.references = const <ArticleReference>[],
    this.press = const <ArticleReference>[],
    this.tags = const <ArticleTag>[],
    this.updatedAt,
    super.categoryName,
    super.categorySlug,
    super.authorName,
    super.publishedAt,
    super.readingMinutes,
    super.coverImageUrl,
    super.coverImageWidth,
    super.coverImageThumbUrl,
    super.coverImageAlt,
    super.coverImageCredit,
    super.coverImageLicense,
    super.coverImageSourceUrl,
  });

  /// Opérations Delta Quill (`content.ops`) : source de vérité du texte.
  final List<Map<String, dynamic>> contentOps;
  final Map<String, dynamic>? infobox;

  /// Toutes les références, dans l'ordre des appels `[n]` du corps.
  final List<ArticleReference> references;

  /// Les seuls jalons de presse, déjà triés dans l'ordre du temps par l'API.
  final List<ArticleReference> press;

  final List<ArticleTag> tags;

  /// Dernière modification enregistrée par l'API (`updated_at`), distincte
  /// de la date de publication.
  final DateTime? updatedAt;

  factory ArticleDetail.fromJson(Map<String, dynamic> json) {
    final base = ArticleSummary.fromJson(json);
    final content = json['content'] as Map<String, dynamic>?;
    final ops = (content?['ops'] as List<dynamic>?) ?? const <dynamic>[];
    final tags = (json['tags'] as List<dynamic>?) ?? const <dynamic>[];
    final references =
        (json['references'] as List<dynamic>?) ?? const <dynamic>[];
    final parsedReferences = references
        .map((ref) => ArticleReference.fromJson(ref as Map<String, dynamic>))
        .toList(growable: false);
    // L'API sert `press` à part ; une réponse plus ancienne n'en a pas, et
    // les jalons se déduisent alors du registre de chaque référence.
    final press = json['press'] as List<dynamic>?;
    final servedPress = press
        ?.map((ref) => ArticleReference.fromJson(ref as Map<String, dynamic>))
        .toList(growable: false);
    // Une réponse plus ancienne ne sert pas `press` : les jalons se déduisent
    // alors du registre de chaque référence. Dans les deux cas la section est
    // chronologique — c'est un parcours, pas l'ordre des appels `[n]`.
    final sourcePress =
        servedPress ??
        parsedReferences
            .where((reference) => reference.isPress)
            .toList(growable: false);
    final orderedPress = [...sourcePress]
      ..sort((a, b) {
        final left = a.publishedOn ?? DateTime(a.year ?? 0);
        final right = b.publishedOn ?? DateTime(b.year ?? 0);
        return left.compareTo(right);
      });
    final updated = json['updated_at'] as String?;

    return ArticleDetail(
      slug: base.slug,
      title: base.title,
      summary: base.summary,
      typeLabel: base.typeLabel,
      categoryName: base.categoryName,
      categorySlug: base.categorySlug,
      authorName: base.authorName,
      publishedAt: base.publishedAt,
      readingMinutes: base.readingMinutes,
      coverImageUrl: base.coverImageUrl,
      coverImageWidth: base.coverImageWidth,
      coverImageThumbUrl: base.coverImageThumbUrl,
      coverImageAlt: base.coverImageAlt,
      coverImageCredit: base.coverImageCredit,
      coverImageLicense: base.coverImageLicense,
      coverImageSourceUrl: base.coverImageSourceUrl,
      contentOps: ops.whereType<Map<String, dynamic>>().toList(growable: false),
      infobox: json['infobox'] as Map<String, dynamic>?,
      tags: tags
          .map((tag) => ArticleTag.fromJson(tag as Map<String, dynamic>))
          .toList(growable: false),
      updatedAt: updated == null ? null : DateTime.tryParse(updated),
      references: parsedReferences,
      press: orderedPress,
    );
  }
}

/// Page de résultats : `{ data, meta: { page, limit, total } }`.
class PagedArticles {
  const PagedArticles({
    required this.items,
    required this.page,
    required this.limit,
    required this.total,
  });

  final List<ArticleSummary> items;
  final int page;
  final int limit;
  final int total;

  bool get hasMore => page * limit < total;

  factory PagedArticles.fromJson(Map<String, dynamic> json) {
    final meta =
        (json['meta'] as Map<String, dynamic>?) ?? const <String, dynamic>{};
    final data = (json['data'] as List<dynamic>?) ?? const <dynamic>[];

    return PagedArticles(
      items: data
          .map((item) => ArticleSummary.fromJson(item as Map<String, dynamic>))
          .toList(growable: false),
      page: (meta['page'] as num?)?.toInt() ?? 1,
      limit: (meta['limit'] as num?)?.toInt() ?? data.length,
      total: (meta['total'] as num?)?.toInt() ?? data.length,
    );
  }
}

/// Étiquette d'un article : son nom affiché et son adresse (`/etiquettes/…`).
class ArticleTag {
  const ArticleTag({required this.name, required this.slug});

  final String name;
  final String slug;

  factory ArticleTag.fromJson(Map<String, dynamic> json) {
    final name = json['name'] as String? ?? '';

    return ArticleTag(name: name, slug: json['slug'] as String? ?? '');
  }
}
