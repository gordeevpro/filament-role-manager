<?php

namespace GordeevPro\StarterKit\Filament\Roles\Pages;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use GordeevPro\StarterKit\Filament\Roles\Concerns\SyncsRolePermissions;
use GordeevPro\StarterKit\Filament\Roles\RoleResource;
use GordeevPro\StarterKit\Permissions\Roles;
use Illuminate\Contracts\Support\Htmlable;

class EditRole extends EditRecord
{
    use SyncsRolePermissions;

    protected static string $resource = RoleResource::class;

    public function getTitle(): string|Htmlable
    {
        return Roles::label($this->roleName());
    }

    public function getSubheading(): ?string
    {
        return Roles::description($this->roleName());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('restoreDefaults')
                ->label(__('starter-kit::permissions.defaults.action'))
                ->icon(Heroicon::OutlinedArrowUturnLeft)
                ->color('gray')
                ->visible(fn (): bool => Roles::builtIn($this->roleName()) !== null && ! Roles::isSuperAdmin($this->roleName()))
                ->action(function (): void {
                    $role = Roles::builtIn($this->roleName());

                    if ($role === null) {
                        return;
                    }

                    $available = Roles::availablePermissions((string) $this->getRecord()->getAttribute('guard_name'));
                    $this->data['permissions'] = array_values(array_intersect($role->defaultPermissions($available), $available));

                    Notification::make()
                        ->title(__('starter-kit::permissions.defaults.done'))
                        ->body(__('starter-kit::permissions.defaults.save'))
                        ->success()
                        ->send();
                }),
            DeleteAction::make()
                ->modalDescription(fn (): string => __('starter-kit::permissions.delete.users', ['count' => Roles::usersCount($this->getRecord())])),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['permissions'] = $this->getRecord()->permissions()->pluck('name')->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->pullPermissions($data);
    }

    protected function afterSave(): void
    {
        $this->pushPermissions($this->getRecord());
    }

    protected function hasUnsavedDataChangesAlert(): bool
    {
        return true;
    }

    private function roleName(): string
    {
        return (string) $this->getRecord()->getAttribute('name');
    }
}
