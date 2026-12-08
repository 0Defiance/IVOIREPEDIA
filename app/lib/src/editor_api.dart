import 'dart:convert';

import 'package:http/http.dart' as http;

import 'api.dart' show ApiException, apiBaseUrl;

/// Brouillon tel que le serveur le renvoie (identité, état, version).
class Draft {
  const Draft({
    required this.id,
    required this.slug,
    required this.status,
    required this.lockVersion,
  });

  factory Draft.fromJson(Map<String, dynamic> json) {
    return Draft(
      id: (json['id'] ?? '').toString(),
      slug: (json['slug'] ?? '').toString(),
      status: (json['status'] ?? 'DRAFT').toString(),
      lockVersion: (json['lock_version'] as num?)?.toInt() ?? 0,
    );
  }

  final String id;
  final String slug;
  final String status;

  /// Version du serveur : renvoyée à l'enregistrement suivant, elle vaut
  /// « j'ai travaillé sur cette version ». Une autre valeur → 409.
  final int lockVersion;
}

/// Contrat d'écriture utilisé par l'éditeur. Les tests fournissent une
/// implémentation en mémoire : aucun réseau n'est nécessaire.
abstract interface class EditorApi {
  /// Dépose le brouillon pour relecture (transition `submit` du workflow).
  ///
  /// `lockVersion` est la version que l'écran a affichée : le serveur refuse
  /// le dépôt (409) si elle a changé depuis, plutôt que de faire relire un
  /// texte que l'auteur n'a pas vu.
  Future<Draft> submitDraft({
    required String token,
    required String id,
    required int lockVersion,
  });

  Future<Draft> createDraft({
    required String token,
    required String title,
    required String summary,
    required String body,
    required String category,
  });

  Future<Draft> updateDraft({
    required String token,
    required String id,
    required String title,
    required String summary,
    required String body,
    required String category,
    required int lockVersion,
  });
}

/// Client HTTP des routes `/api/v1/editor/drafts`.
class HttpEditorApi implements EditorApi {
  HttpEditorApi({http.Client? client, String? baseUrl})
    : _client = client ?? http.Client(),
      _baseUrl = baseUrl ?? apiBaseUrl;

  final http.Client _client;
  final String _baseUrl;

  @override
  Future<Draft> createDraft({
    required String token,
    required String title,
    required String summary,
    required String body,
    required String category,
  }) {
    return _send(
      () => _client.post(
        Uri.parse('$_baseUrl/editor/drafts'),
        headers: _headers(token),
        body: jsonEncode({
          'title': title,
          'summary': summary,
          'body': body,
          'category': category,
        }),
      ),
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
  }) {
    return _send(
      () => _client.patch(
        Uri.parse('$_baseUrl/editor/drafts/$id'),
        headers: _headers(token),
        body: jsonEncode({
          'title': title,
          'summary': summary,
          'body': body,
          'category': category,
          'lock_version': lockVersion,
        }),
      ),
    );
  }

  @override
  Future<Draft> submitDraft({
    required String token,
    required String id,
    required int lockVersion,
  }) {
    return _send(
      () => _client.post(
        Uri.parse('$_baseUrl/editor/drafts/$id/submit'),
        headers: _headers(token),
        body: jsonEncode({'lock_version': lockVersion}),
      ),
    );
  }

  Map<String, String> _headers(String token) => {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'Authorization': 'Bearer $token',
  };

  Future<Draft> _send(Future<http.Response> Function() request) async {
    late final http.Response response;

    try {
      response = await request();
    } on Exception {
      throw const ApiException(
        'Impossible de joindre IVOIREPEDIA. Vérifiez votre connexion.',
      );
    }

    Map<String, dynamic>? payload;

    try {
      final decoded = jsonDecode(utf8.decode(response.bodyBytes));
      if (decoded is Map<String, dynamic>) {
        payload = decoded;
      }
    } on FormatException {
      payload = null;
    }

    if (response.statusCode >= 200 && response.statusCode < 300) {
      final data = payload?['data'];
      if (data is! Map<String, dynamic>) {
        throw const ApiException('Réponse inattendue du serveur.');
      }

      return Draft.fromJson(data);
    }

    throw ApiException(
      _message(payload, response.statusCode),
      statusCode: response.statusCode,
    );
  }

  String _message(Map<String, dynamic>? payload, int status) {
    final error = payload?['error'];
    if (error is Map && error['message'] is String) {
      return error['message'] as String;
    }

    final errors = payload?['errors'];
    if (errors is Map && errors.isNotEmpty) {
      final first = errors.values.first;
      if (first is List && first.isNotEmpty) {
        return '${first.first}';
      }
    }

    final message = payload?['message'];
    if (message is String && message.isNotEmpty) {
      return message;
    }

    return 'Le serveur a répondu $status.';
  }
}
