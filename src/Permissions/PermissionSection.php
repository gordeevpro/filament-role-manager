<?php

namespace GordeevPro\StarterKit\Permissions;

use BackedEnum;
use Illuminate\Contracts\Support\Htmlable;

class PermissionSection
{
    public const RESOURCE = 'resource';

    public const PAGE = 'page';

    public const WIDGET = 'widget';

    public const ACTION = 'action';

    public const LEVELS = ['none', 'view', 'edit', 'full'];

    public function __construct(
        public readonly string $key,
        public readonly string $kind,
        public readonly array $permissions,
        public readonly string $label = '',
        public readonly ?string $hint = null,
        public readonly string|BackedEnum|Htmlable|null $icon = null,
        public readonly string $group = '',
        public readonly int $groupSort = 0,
        public readonly int $sort = 0,
    ) {}

    public function isResource(): bool
    {
        return $this->kind === self::RESOURCE;
    }

    public function levels(): array
    {
        $levels = [];

        foreach ($this->levelSets() as $level => $names) {
            if (! in_array($names, $levels, true)) {
                $levels[$level] = $names;
            }
        }

        return $levels;
    }

    public function aliases(): array
    {
        $levels = $this->levels();

        return array_map(fn (array $names): string => (string) array_search($names, $levels, true), $this->levelSets());
    }

    public function grantedIn(array $granted): array
    {
        return array_values(array_intersect($this->permissions, $granted));
    }

    public function levelFor(array $granted): ?string
    {
        $mine = $this->grantedIn($granted);
        sort($mine);

        foreach ($this->levels() as $level => $names) {
            sort($names);

            if ($names === $mine) {
                return $level;
            }
        }

        return null;
    }

    public function toJs(): array
    {
        return [
            'kind' => $this->kind,
            'permissions' => array_values($this->permissions),
            'levels' => $this->levels(),
            'aliases' => $this->aliases(),
        ];
    }

    private function levelSets(): array
    {
        $all = array_values($this->permissions);

        if (! $this->isResource()) {
            return ['none' => [], 'view' => $all, 'edit' => $all, 'full' => $all];
        }

        return [
            'none' => [],
            'view' => array_values(array_intersect_key($this->permissions, array_flip(PermissionRegistry::VIEW_ACTIONS))),
            'edit' => array_values(array_diff_key($this->permissions, array_flip(PermissionRegistry::DESTRUCTIVE_ACTIONS))),
            'full' => $all,
        ];
    }
}
