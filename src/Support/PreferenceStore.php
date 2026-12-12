<?php

namespace Renish437\Saasify\Support;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class PreferenceStore
{
    public const TABLE = 'saasify_theme_preferences';
    public const LEGACY_TABLE = 'saasify_preferences';

    public function key(): string
    {
        $user = Filament::auth()->user();
        abort_unless($user !== null, 403);

        return hash('sha256', json_encode([
            Filament::getId(),
            Filament::getAuthGuard(),
            $user::class,
            (string) $user->getAuthIdentifier(),
        ], JSON_THROW_ON_ERROR));
    }

    protected function table(): ?string
    {
        if (Schema::hasTable(self::TABLE)) {
            return self::TABLE;
        }

        if (Schema::hasTable(self::LEGACY_TABLE)) {
            return self::LEGACY_TABLE;
        }

        return null;
    }

    /** @return array<string, string> */
    public function read(): array
    {
        $cacheKey = 'saasify.preferences.'.$this->key();

        if (request()->attributes->has($cacheKey)) {
            return request()->attributes->get($cacheKey);
        }

        $table = $this->table();

        if ($table === null) {
            request()->attributes->set($cacheKey, []);

            return [];
        }

        $json = DB::table($table)->where('key', $this->key())->value('preferences');
        $values = is_string($json) ? json_decode($json, true) : [];
        $values = is_array($values) ? ThemeOptions::sanitize($values) : [];
        request()->attributes->set($cacheKey, $values);

        return $values;
    }

    /**
     * Panel-wide snapshot of the saved look. Auth pages render for guests who
     * have no per-user preference row, so the customizer's colors/layout are
     * mirrored here whenever a user saves, letting login/register/etc. match.
     *
     * @return array<string, string>
     */
    public function readSnapshot(?string $panelId = null): array
    {
        $key = $this->snapshotKey($panelId);
        $cacheKey = 'saasify.snapshot.'.$key;

        if (request()->attributes->has($cacheKey)) {
            return request()->attributes->get($cacheKey);
        }

        $table = $this->table();

        if ($table === null) {
            request()->attributes->set($cacheKey, []);

            return [];
        }

        try {
            $json = DB::table($table)->where('key', $key)->value('preferences');
        } catch (\Throwable) {
            $json = null;
        }

        $values = is_string($json) ? json_decode($json, true) : [];
        $values = is_array($values) ? ThemeOptions::sanitize($values) : [];
        request()->attributes->set($cacheKey, $values);

        return $values;
    }

    /** @param array<string, string> $values */
    public function writeSnapshot(?string $panelId, array $values): void
    {
        $table = $this->table() ?? self::TABLE;

        if (! Schema::hasTable($table)) {
            return;
        }

        $key = $this->snapshotKey($panelId);
        $merged = array_replace($this->readSnapshot($panelId), ThemeOptions::sanitize($values));

        DB::table($table)->upsert([
            'key' => $key,
            'preferences' => json_encode($merged, JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ], ['key'], ['preferences', 'updated_at']);

        request()->attributes->set('saasify.snapshot.'.$key, $merged);
    }

    public function snapshotKey(?string $panelId = null): string
    {
        if ($panelId === null || $panelId === '') {
            try {
                $panelId = app()->bound('filament') ? (Filament::getId() ?: 'admin') : 'admin';
            } catch (\Throwable) {
                $panelId = 'admin';
            }
        }

        return 'panel:'.$panelId;
    }

    /** @param array<string, string> $values */
    public function write(array $values): void
    {
        $key = $this->key();
        $table = $this->table() ?? self::TABLE;

        if (! Schema::hasTable($table)) {
            return;
        }

        if ($values === []) {
            DB::table($table)->where('key', $key)->delete();
        } else {
            DB::table($table)->upsert([
                'key' => $key,
                'preferences' => json_encode($values, JSON_THROW_ON_ERROR),
                'created_at' => now(),
                'updated_at' => now(),
            ], ['key'], ['preferences', 'updated_at']);
        }

        request()->attributes->set('saasify.preferences.'.$key, $values);
        request()->attributes->set('saasify.preferences.'.$key, $values);
    }
}
