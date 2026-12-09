<?php

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Purge de `verification_tokens`.
 *
 * La table gardait tout : chaque lien envoyé y laissait une ligne, utilisée ou
 * périmée. La commande `tokens:purge` supprime celles qu'aucun clic ne peut
 * plus consommer et laisse les liens vivants ; le nouvel envoi d'un lien purge
 * aussi au passage, puisque la tâche planifiée du compte n'existe pas encore.
 */
uses(RefreshDatabase::class);

/** Écrit une ligne de jeton et renvoie son identifiant. */
function tokenRow(User $user, string $type, string $expiresAt, ?string $usedAt = null): string
{
    $id = (string) Str::uuid();

    DB::table('verification_tokens')->insert([
        'id' => $id,
        'user_id' => $user->getKey(),
        'type' => $type,
        'token_hash' => hash('sha256', $id),
        'expires_at' => now()->modify($expiresAt),
        'used_at' => $usedAt === null ? null : now()->modify($usedAt),
        'created_at' => now()->subDay(),
        'updated_at' => now()->subDay(),
    ]);

    return $id;
}

it('supprime les jetons utilisés et périmés, sans toucher aux liens vivants', function () {
    $user = User::factory()->unverified()->create();

    $used = tokenRow($user, 'EMAIL_VERIFY', '+1 day', '-1 hour');
    $expired = tokenRow($user, 'PASSWORD_RESET', '-1 hour');
    $expiredUsed = tokenRow($user, 'EMAIL_CHANGE', '-2 hours', '-3 hours');
    $live = tokenRow($user, 'EMAIL_VERIFY', '+1 day');

    $this->artisan('tokens:purge')
        ->assertExitCode(0)
        ->expectsOutputToContain('3 jeton(s) utilisé(s) ou périmé(s) supprimé(s).');

    $left = DB::table('verification_tokens')->pluck('id')->all();

    expect($left)->toBe([$live])
        ->not->toContain($used, $expired, $expiredUsed);

    // Un second passage n'a plus rien à faire.
    $this->artisan('tokens:purge')
        ->assertExitCode(0)
        ->expectsOutputToContain('0 jeton(s) utilisé(s) ou périmé(s) supprimé(s).');

    expect(DB::table('verification_tokens')->count())->toBe(1);
});

it('compte sans rien supprimer avec --dry-run', function () {
    $user = User::factory()->unverified()->create();

    tokenRow($user, 'EMAIL_VERIFY', '-1 hour');
    tokenRow($user, 'EMAIL_VERIFY', '+1 day');

    $this->artisan('tokens:purge', ['--dry-run' => true])
        ->assertExitCode(0)
        ->expectsOutputToContain('1 jeton(s) utilisé(s) ou périmé(s) seraient supprimés.');

    expect(DB::table('verification_tokens')->count())->toBe(2);
});

it('purge au passage quand un nouveau lien part', function () {
    $user = User::factory()->unverified()->create(['email' => 'awa@example.test']);
    $session = ApiToken::issue($user);

    tokenRow($user, 'EMAIL_VERIFY', '-1 hour');
    tokenRow($user, 'PASSWORD_RESET', '+1 hour', '-2 minutes');

    $this->withToken($session)
        ->postJson('/api/v1/auth/email/verification')
        ->assertOk()
        ->assertJsonPath('data.email_verified', false);

    // Il ne reste que le lien qui vient de partir.
    $rows = DB::table('verification_tokens')->get();

    expect($rows)->toHaveCount(1)
        ->and($rows->first()->type)->toBe('EMAIL_VERIFY')
        ->and($rows->first()->used_at)->toBeNull();
});
