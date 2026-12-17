<?php

namespace GordeevPro\StarterKit\Permissions;

use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\WidgetConfiguration;
use GordeevPro\StarterKit\Permissions\Concerns\HasPagePermission;
use GordeevPro\StarterKit\Permissions\Concerns\HasWidgetPermission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use ReflectionMethod;
use UnitEnum;

class PermissionRegistry
{
    public const RESOURCE_ACTIONS = [
        'viewAny', 'view', 'create', 'update', 'delete', 'deleteAny',
        'restore', 'restoreAny', 'forceDelete', 'forceDeleteAny', 'replicate', 'reorder',
    ];

    public const VIEW_ACTIONS = ['viewAny', 'view'];

    public const DESTRUCTIVE_ACTIONS = ['forceDelete', 'forceDeleteAny'];

    private const DASHBOARD_SORT = -1000;

    private const OTHER_SORT = 100000;

    private const ACTIONS_SORT = 200000;

    private array $sections = [];

    private array $sources = [];

    public function names(?Panel $panel = null): array
    {
        return collect($this->sections($panel))
            ->flatMap(fn (PermissionSection $section): array => array_values($section->permissions))
            ->unique()
            ->values()
            ->all();
    }

    public function section(string $key, ?Panel $panel = null): ?PermissionSection
    {
        return collect($this->sections($panel))->first(fn (PermissionSection $section): bool => $section->key === $key);
    }

    public function groups(?Panel $panel = null): array
    {
        return collect($this->sections($panel))
            ->sortBy([['groupSort', 'asc'], ['group', 'asc'], ['sort', 'asc'], ['label', 'asc']])
            ->groupBy('group')
            ->map(fn ($sections, string $group): array => ['label' => $group, 'sections' => $sections->values()->all()])
            ->values()
            ->all();
    }

    public function sections(?Panel $panel = null): array
    {
        $panel ??= Filament::getCurrentOrDefaultPanel();

        return $this->sections[$panel->getId().'|'.app()->getLocale()] ??= $this->discover($panel);
    }

    public function flush(): void
    {
        $this->sections = [];
    }

    private function discover(Panel $panel): array
    {
        $sections = [];
        $keys = [];
        $navigationGroups = $this->navigationGroupOrder($panel);
        $dashboardGroup = $this->dashboardGroup($panel);

        foreach ($panel->getResources() as $resource) {
            $permissions = $this->resourcePermissions($resource);

            if ($permissions === []) {
                continue;
            }

            [$group, $groupSort] = $this->placement($resource, $navigationGroups);

            $sections[] = new PermissionSection(
                key: $this->key(PermissionSection::RESOURCE, $resource, $keys),
                kind: PermissionSection::RESOURCE,
                permissions: $permissions,
                label: (string) $resource::getNavigationLabel(),
                icon: $resource::getNavigationIcon(),
                group: $group,
                groupSort: $groupSort,
                sort: (int) $resource::getNavigationSort(),
            );
        }

        foreach ($panel->getPages() as $page) {
            if (! $this->uses($page, HasPagePermission::class)) {
                continue;
            }

            [$group, $groupSort] = is_subclass_of($page, Dashboard::class)
                ? [$dashboardGroup, self::DASHBOARD_SORT]
                : $this->placement($page, $navigationGroups);

            $sections[] = new PermissionSection(
                key: $this->key(PermissionSection::PAGE, $page, $keys),
                kind: PermissionSection::PAGE,
                permissions: ['view' => $page::getPermissionName()],
                label: $page::getPermissionLabel(),
                icon: $page::getNavigationIcon(),
                group: $group,
                groupSort: $groupSort,
                sort: (int) $page::getNavigationSort(),
            );
        }

        foreach ($panel->getWidgets() as $widget) {
            $widget = $widget instanceof WidgetConfiguration ? $widget->widget : $widget;

            if (! $this->uses($widget, HasWidgetPermission::class)) {
                continue;
            }

            $sections[] = new PermissionSection(
                key: $this->key(PermissionSection::WIDGET, $widget, $keys),
                kind: PermissionSection::WIDGET,
                permissions: ['view' => $widget::getPermissionName()],
                label: $widget::getPermissionLabel(),
                hint: __('starter-kit::permissions.hints.widget'),
                icon: Heroicon::OutlinedPresentationChartBar,
                group: $dashboardGroup,
                groupSort: self::DASHBOARD_SORT,
                sort: PHP_INT_MAX,
            );
        }

        $sort = 0;

        foreach ((array) config('filament-gsk-core.permissions.custom', []) as $name => $translation) {
            $name = is_int($name) ? (string) $translation : (string) $name;
            $translation = is_string($translation) && $translation !== $name ? $translation : null;

            $sections[] = new PermissionSection(
                key: $this->key(PermissionSection::ACTION, Str::after($name, ':'), $keys),
                kind: PermissionSection::ACTION,
                permissions: ['view' => $name],
                label: $translation !== null && Lang::has($translation.'.label') ? __($translation.'.label') : Str::headline(Str::after($name, ':')),
                hint: $translation !== null && Lang::has($translation.'.hint') ? __($translation.'.hint') : null,
                icon: Heroicon::OutlinedBolt,
                group: __('starter-kit::permissions.groups.actions'),
                groupSort: self::ACTIONS_SORT,
                sort: $sort++,
            );
        }

        return $sections;
    }

    private function resourcePermissions(string $resource): array
    {
        $policy = Gate::getPolicyFor($resource::getModel());

        if ($policy === null) {
            return [];
        }

        $permissions = [];

        foreach (self::RESOURCE_ACTIONS as $action) {
            if (! method_exists($policy, $action)) {
                continue;
            }

            $name = $this->checkedPermission(new ReflectionMethod($policy, $action));

            if ($name !== null) {
                $permissions[$action] = $name;
            }
        }

        return $permissions;
    }

    private function checkedPermission(ReflectionMethod $method): ?string
    {
        $file = $method->getFileName();

        if ($file === false) {
            return null;
        }

        $lines = $this->sources[$file] ??= file($file) ?: [];
        $body = implode('', array_slice($lines, $method->getStartLine() - 1, $method->getEndLine() - $method->getStartLine() + 1));

        return preg_match('/[\'"]([A-Za-z][\w-]*:[A-Za-z][\w.-]*)[\'"]/', $body, $match) === 1 ? $match[1] : null;
    }

    private function placement(string $class, array $navigationGroups): array
    {
        $cluster = method_exists($class, 'getCluster') ? $class::getCluster() : null;

        if ($cluster !== null) {
            return [(string) $cluster::getNavigationLabel(), (int) $cluster::getNavigationSort()];
        }

        $group = $this->label($class::getNavigationGroup());

        if ($group === null) {
            return [__('starter-kit::permissions.groups.other'), self::OTHER_SORT];
        }

        $position = array_search($group, $navigationGroups, true);

        return [$group, $position === false ? self::OTHER_SORT - 1 : 1000 + $position];
    }

    private function navigationGroupOrder(Panel $panel): array
    {
        return array_values(array_filter(array_map(
            fn (mixed $group): ?string => $this->label($group instanceof NavigationGroup ? $group->getLabel() : $group),
            $panel->getNavigationGroups(),
        )));
    }

    private function dashboardGroup(Panel $panel): string
    {
        foreach ($panel->getPages() as $page) {
            if (is_subclass_of($page, Dashboard::class)) {
                return (string) $page::getNavigationLabel();
            }
        }

        return __('starter-kit::permissions.groups.dashboard');
    }

    private function label(mixed $value): ?string
    {
        return match (true) {
            $value instanceof HasLabel => (string) $value->getLabel(),
            $value instanceof UnitEnum => $value->name,
            filled($value) => (string) $value,
            default => null,
        };
    }

    private function uses(string $class, string $trait): bool
    {
        return class_exists($class) && in_array($trait, class_uses_recursive($class), true);
    }

    private function key(string $kind, string $class, array &$keys): string
    {
        $base = $kind.'.'.Str::camel(class_basename($class));
        $key = $base;
        $suffix = 2;

        while (isset($keys[$key])) {
            $key = $base.$suffix++;
        }

        $keys[$key] = true;

        return $key;
    }
}
