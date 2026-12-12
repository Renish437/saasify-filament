<?php

namespace Renish437\Saasify\Support;

use Filament\Facades\Filament;
use Renish437\Saasify\SaasifyPlugin;

class ActionIcon
{
    public static function for(?string $icon): ?string
    {
        $panel = Filament::getCurrentPanel();

        if (! $panel?->hasPlugin('saasify')) {
            return null;
        }

        $plugin = $panel->getPlugin('saasify');

        return $plugin instanceof SaasifyPlugin ? $icon : null;
    }
}
