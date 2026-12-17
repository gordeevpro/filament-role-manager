<?php

namespace GordeevPro\StarterKit\Permissions;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

interface BuiltInRole extends HasColor, HasDescription, HasIcon, HasLabel
{
    public function rank(): int;

    public function defaultPermissions(array $available): array;
}
