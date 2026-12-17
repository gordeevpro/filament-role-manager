<?php

namespace GordeevPro\StarterKit\Filament\Roles;

use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use GordeevPro\StarterKit\Filament\Roles\Pages\EditRole;
use GordeevPro\StarterKit\Filament\Roles\Pages\ListRoles;
use GordeevPro\StarterKit\Permissions\BuiltInRole;
use GordeevPro\StarterKit\Permissions\Roles;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Unique;

class RoleResource extends Resource
{
    protected static ?string $slug = 'roles';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    public static function getModel(): string
    {
        return Roles::roleModel();
    }

    public static function getModelLabel(): string
    {
        return __('starter-kit::permissions.navigation.model');
    }

    public static function getPluralModelLabel(): string
    {
        return __('starter-kit::permissions.navigation.plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('starter-kit::permissions.navigation.label');
    }

    public static function getNavigationGroup(): ?string
    {
        $panel = Filament::getCurrentOrDefaultPanel();

        return $panel?->hasPlugin('starter-kit') ? $panel->getPlugin('starter-kit')->getRolesNavigationGroup() : null;
    }

    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        return $record === null ? null : Roles::label((string) $record->getAttribute('name'));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('starter-kit::permissions.form.about'))
                    ->icon(Heroicon::OutlinedIdentification)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('starter-kit::permissions.form.name'))
                            ->helperText(fn (?Model $record): string => static::isBuiltIn($record) ? __('starter-kit::permissions.form.built_in') : __('starter-kit::permissions.form.name_help'))
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('guard_name', Roles::guard()))
                            ->formatStateUsing(fn (?string $state): ?string => Roles::isBuiltIn($state) ? Roles::label($state) : $state)
                            ->disabled(fn (?Model $record): bool => static::isBuiltIn($record))
                            ->dehydrated(fn (?Model $record): bool => ! static::isBuiltIn($record)),
                    ])
                    ->columnSpanFull(),
                Callout::make(__('starter-kit::permissions.super_admin.heading'))
                    ->description(__('starter-kit::permissions.super_admin.body'))
                    ->icon(Heroicon::OutlinedSparkles)
                    ->info()
                    ->visible(fn (?Model $record): bool => Roles::isSuperAdmin($record?->getAttribute('name')))
                    ->columnSpanFull(),
                PermissionsEditor::make('permissions')
                    ->hiddenLabel()
                    ->hidden(fn (?Model $record): bool => Roles::isSuperAdmin($record?->getAttribute('name')))
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('starter-kit::permissions.table.role'))
                    ->badge()
                    ->weight(FontWeight::Medium)
                    ->formatStateUsing(fn (string $state): string => Roles::label($state))
                    ->icon(fn (string $state): string|BackedEnum => Roles::icon($state))
                    ->color(fn (string $state): string => Roles::color($state))
                    ->description(fn (Model $record): string => Roles::description((string) $record->getAttribute('name')))
                    ->wrap()
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->where(
                        fn (Builder $query): Builder => $query
                            ->where('name', 'like', '%'.$search.'%')
                            ->orWhereIn('name', Roles::namesMatching($search)),
                    )),
                TextColumn::make('users_count')
                    ->label(__('starter-kit::permissions.table.users'))
                    ->counts('users')
                    ->badge()
                    ->color('gray')
                    ->icon(Heroicon::OutlinedUsers)
                    ->alignCenter(),
                TextColumn::make('permissions_count')
                    ->label(__('starter-kit::permissions.table.permissions'))
                    ->counts('permissions')
                    ->badge()
                    ->color('primary')
                    ->icon(Heroicon::OutlinedKey)
                    ->formatStateUsing(fn (int $state, Model $record): string => Roles::isSuperAdmin((string) $record->getAttribute('name')) ? __('starter-kit::permissions.table.all') : (string) $state)
                    ->alignCenter(),
                TextColumn::make('updated_at')
                    ->label(__('starter-kit::permissions.table.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort(fn (Builder $query): Builder => static::orderByRank($query))
            ->filters([
                SelectFilter::make('name')
                    ->label(__('starter-kit::permissions.table.role'))
                    ->options(fn (): array => static::builtInOptions())
                    ->native(false)
                    ->visible(fn (): bool => Roles::builtInCases() !== []),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make()
                        ->modalDescription(fn (Model $record): string => __('starter-kit::permissions.delete.users', ['count' => Roles::usersCount($record)])),
                ]),
            ]);
    }

    public static function isBuiltIn(?Model $record): bool
    {
        return $record !== null && Roles::isBuiltIn((string) $record->getAttribute('name'));
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoles::route('/'),
            'edit' => EditRole::route('/{record}/edit'),
        ];
    }

    private static function builtInOptions(): array
    {
        return collect(Roles::builtInCases())
            ->mapWithKeys(fn (BuiltInRole $role): array => [(string) $role->value => (string) $role->getLabel()])
            ->all();
    }

    private static function orderByRank(Builder $query): Builder
    {
        $names = array_values(array_unique([Roles::superAdmin(), ...array_keys(static::builtInOptions())]));
        usort($names, fn (string $a, string $b): int => Roles::rank($b) <=> Roles::rank($a));

        if ($names === []) {
            return $query->orderBy('name');
        }

        $cases = implode(' ', array_map(fn (int $position): string => 'when ? then '.$position, array_keys($names)));

        return $query
            ->orderByRaw('case name '.$cases.' else '.count($names).' end', $names)
            ->orderBy('name');
    }
}
