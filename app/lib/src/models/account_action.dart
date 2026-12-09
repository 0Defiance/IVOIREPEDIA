import 'package:flutter/foundation.dart';

/// Une action d'administration sur le compte du lecteur connecté.
///
/// L'API `GET /api/v1/auth/account-actions` renvoie le journal du compte :
/// rôle, suspension, réactivation. [detail] n'est rempli que pour un changement
/// de rôle (« Rôle : Contributeur → Éditeur. ») ; les notes internes du panneau
/// ne sortent pas.
@immutable
class AccountActionEntry {
  const AccountActionEntry({
    required this.type,
    required this.label,
    this.detail,
    this.actor,
    this.createdAt,
  });

  /// `ROLE_CHANGED`, `SUSPENDED` ou `REINSTATED`.
  final String type;

  /// Phrase déjà lisible : « Rôle changé », « Compte suspendu »…
  final String label;

  /// Précision facultative, lisible par la personne.
  final String? detail;

  /// Nom de l'administrateur qui a agi.
  final String? actor;

  final DateTime? createdAt;

  factory AccountActionEntry.fromJson(Map<String, dynamic> json) {
    final raw = json['created_at'];

    return AccountActionEntry(
      type: (json['type'] ?? '') as String,
      label: (json['label'] ?? '') as String,
      detail: json['detail'] as String?,
      actor: json['actor'] as String?,
      createdAt: raw is String ? DateTime.tryParse(raw)?.toLocal() : null,
    );
  }
}
