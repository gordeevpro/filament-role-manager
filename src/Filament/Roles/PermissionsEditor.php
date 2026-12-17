<?php

namespace GordeevPro\StarterKit\Filament\Roles;

use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Field;
use Filament\Support\Enums\Width;
use GordeevPro\StarterKit\Permissions\PermissionRegistry;
use GordeevPro\StarterKit\Permissions\PermissionSection;

class PermissionsEditor extends Field
{
    protected string $view = 'starter-kit::roles.permissions-editor';

    protected function setUp(): void
    {
        parent::setUp();

        $this->default([]);

        $this->afterStateHydrated(function (self $component, mixed $state): void {
            $component->state(static::normalize($state));
        });

        $this->registerActions([
            fn (self $component): Action => $component->getDetailsAction(),
        ]);
    }

    public function getGroups(): array
    {
        return app(PermissionRegistry::class)->groups();
    }

    public function getSectionsForJs(): array
    {
        return collect(app(PermissionRegistry::class)->sections())
            ->mapWithKeys(fn (PermissionSection $section): array => [$section->key => $section->toJs()])
            ->all();
    }

    public function getLevelLabels(): array
    {
        return collect(PermissionSection::LEVELS)
            ->mapWithKeys(fn (string $level): array => [$level => __('starter-kit::permissions.levels.'.$level)])
            ->all();
    }

    public function getLevelHints(): array
    {
        return collect(PermissionSection::LEVELS)
            ->mapWithKeys(fn (string $level): array => [$level => __('starter-kit::permissions.level_hints.'.$level)])
            ->all();
    }

    public function getLabels(): array
    {
        return [
            'count' => __('starter-kit::permissions.editor.count'),
            'custom' => __('starter-kit::permissions.editor.custom'),
        ];
    }

    public function getGranted(): array
    {
        return static::normalize($this->getState());
    }

    public function getSummary(PermissionSection $section, array $granted): string
    {
        $text = __('starter-kit::permissions.editor.count', [
            'granted' => count($section->grantedIn($granted)),
            'total' => count($section->permissions),
        ]);

        return $section->levelFor($granted) === null ? __('starter-kit::permissions.editor.custom').' · '.$text : $text;
    }

    public function getDetailsAction(): Action
    {
        return Action::make('permissionDetails')
            ->slideOver()
            ->modalWidth(Width::Medium)
            ->modalHeading(fn (array $arguments, self $component): string => $component->detailsSection($arguments)?->label ?? '')
            ->modalDescription(__('starter-kit::permissions.details.description'))
            ->modalSubmitActionLabel(__('starter-kit::permissions.details.apply'))
            ->fillForm(fn (array $arguments, self $component): array => [
                'granted' => array_keys(array_intersect($component->detailsSection($arguments)?->permissions ?? [], static::normalize($component->getState()))),
            ])
            ->schema(fn (array $arguments, self $component): array => [
                CheckboxList::make('granted')
                    ->label(__('starter-kit::permissions.details.label'))
                    ->options(collect($component->detailsSection($arguments)?->permissions ?? [])
                        ->mapWithKeys(fn (string $permission, string $action): array => [$action => __('starter-kit::permissions.actions.'.$action)])
                        ->all())
                    ->bulkToggleable(),
            ])
            ->action(function (array $data, array $arguments, self $component): void {
                $section = $component->detailsSection($arguments);

                if ($section === null) {
                    return;
                }

                $kept = array_values(array_diff(static::normalize($component->getState()), $section->permissions));
                $granted = array_values(array_intersect_key($section->permissions, array_flip((array) ($data['granted'] ?? []))));

                $component->state(array_values(array_unique([...$kept, ...$granted])));
                $component->callAfterStateUpdated();
            })
            ->disabled(fn (self $component): bool => $component->isDisabled());
    }

    public function detailsSection(array $arguments): ?PermissionSection
    {
        $section = app(PermissionRegistry::class)->section((string) ($arguments['section'] ?? ''));

        return $section?->isResource() ? $section : null;
    }

    public static function normalize(mixed $state): array
    {
        return array_values(array_unique(array_filter(is_array($state) ? $state : [], 'is_string')));
    }
}
