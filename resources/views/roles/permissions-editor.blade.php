@php
    use Filament\Support\View\Components\ButtonComponent;
    use Filament\Support\View\Components\ToggleComponent;
    use Illuminate\Support\Arr;
    use Illuminate\Support\Js;

    $statePath = $getStatePath();
    $isDisabled = $isDisabled();
    $groups = $getGroups();
    $levelLabels = $getLevelLabels();
    $levelHints = $getLevelHints();
    $schemaComponent = $getKey();
    $granted = $getGranted();
    $activeButton = Arr::toCssClasses(\Filament\Support\get_component_color_classes(ButtonComponent::make(), 'primary'));
    $toggleOn = Arr::toCssClasses(['fi-toggle-on', ...\Filament\Support\get_component_color_classes(ToggleComponent::class, 'primary')]);
    $toggleOff = Arr::toCssClasses(['fi-toggle-off', ...\Filament\Support\get_component_color_classes(ToggleComponent::class, 'gray')]);
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        wire:ignore
        wire:key="{{ $this->getId() }}.{{ $statePath }}.permissions-editor"
        x-data="starterKitPermissions({
            state: $wire.{{ $applyStateBindingModifiers("\$entangle('{$statePath}')") }},
            sections: @js($getSectionsForJs()),
            labels: @js($getLabels()),
            disabled: @js($isDisabled),
        })"
        class="flex flex-col gap-4"
        data-permissions-editor
    >
        <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-3">
            <div class="min-w-0 flex-1 basis-80">
                <h2 class="text-base font-semibold text-gray-950 dark:text-white">{{ __('starter-kit::permissions.editor.heading') }}</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('starter-kit::permissions.editor.description') }}</p>
            </div>

            @unless ($isDisabled)
                <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                    <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('starter-kit::permissions.editor.all') }}</span>
                    <div class="fi-btn-group">
                        @foreach ($levelLabels as $level => $label)
                            <button
                                type="button"
                                class="fi-btn fi-size-sm"
                                title="{{ $levelHints[$level] }}"
                                x-on:click="setAll(@js($level))"
                                data-permissions-all="{{ $level }}"
                            >{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            @endunless
        </div>

        @foreach ($groups as $group)
            <section
                class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-950/10 dark:bg-gray-900 dark:ring-white/10"
                data-permissions-group
            >
                <h3 class="border-b border-gray-200 bg-gray-50 px-4 py-2.5 text-sm font-semibold text-gray-950 dark:border-white/10 dark:bg-white/5 dark:text-white">
                    {{ $group['label'] }}
                </h3>

                <ul class="divide-y divide-gray-200 dark:divide-white/10">
                    @foreach ($group['sections'] as $section)
                        @php
                            $key = $section->key;
                            $activeLevel = $section->levelFor($granted);
                            $isOn = $section->grantedIn($granted) !== [];
                        @endphp

                        <li
                            class="flex flex-wrap items-center gap-x-4 gap-y-2 px-4 py-3"
                            data-permission-section="{{ $key }}"
                        >
                            <div class="order-1 flex min-w-0 flex-1 basis-40 items-center gap-3">
                                @if ($section->icon)
                                    <x-filament::icon :icon="$section->icon" class="size-5 shrink-0 text-gray-400 dark:text-gray-500" />
                                @endif

                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-950 dark:text-white">{{ $section->label }}</p>

                                    @if (filled($section->hint))
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $section->hint }}</p>
                                    @endif
                                </div>
                            </div>

                            @if ($section->isResource())
                                <div
                                    class="fi-btn-group order-3 w-full sm:order-2 sm:w-auto"
                                    role="radiogroup"
                                    aria-label="{{ __('starter-kit::permissions.editor.level_for', ['section' => $section->label]) }}"
                                >
                                    @foreach ($section->levels() as $level => $names)
                                        <button
                                            type="button"
                                            role="radio"
                                            @class(['fi-btn fi-size-sm', $activeButton => $activeLevel === $level])
                                            title="{{ $levelHints[$level] }}"
                                            aria-checked="{{ $activeLevel === $level ? 'true' : 'false' }}"
                                            x-bind:class="{ {{ Js::from($activeButton) }}: level(@js($key)) === @js($level) }"
                                            x-bind:aria-checked="level(@js($key)) === @js($level) ? 'true' : 'false'"
                                            x-on:click="setLevel(@js($key), @js($level))"
                                            @disabled($isDisabled)
                                            data-permission-level="{{ $level }}"
                                        >{{ $levelLabels[$level] }}</button>
                                    @endforeach
                                </div>

                                <button
                                    type="button"
                                    class="order-2 inline-flex shrink-0 items-center justify-end gap-1 rounded-md px-1.5 py-1 text-sm text-gray-600 tabular-nums outline-none hover:text-gray-950 focus-visible:ring-2 focus-visible:ring-primary-600 sm:order-3 sm:min-w-28 dark:text-gray-300 dark:hover:text-white"
                                    x-on:click="$wire.mountAction('permissionDetails', { section: @js($key) }, { schemaComponent: @js($schemaComponent) })"
                                    aria-label="{{ __('starter-kit::permissions.editor.details', ['section' => $section->label]) }}"
                                    data-permission-details
                                >
                                    <span x-text="summary(@js($key))">{{ $getSummary($section, $granted) }}</span>
                                    <x-filament::icon icon="heroicon-m-chevron-right" class="size-4 shrink-0" />
                                </button>
                            @else
                                <button
                                    type="button"
                                    role="switch"
                                    @class(['fi-toggle order-2', $isOn ? $toggleOn : $toggleOff])
                                    aria-checked="{{ $isOn ? 'true' : 'false' }}"
                                    x-bind:class="{ {{ Js::from($toggleOn) }}: isOn(@js($key)), {{ Js::from($toggleOff) }}: ! isOn(@js($key)) }"
                                    x-bind:aria-checked="isOn(@js($key)) ? 'true' : 'false'"
                                    x-on:click="toggle(@js($key))"
                                    aria-label="{{ $section->label }}"
                                    @disabled($isDisabled)
                                    data-permission-toggle
                                >
                                    <div>
                                        <div aria-hidden="true"></div>
                                        <div aria-hidden="true"></div>
                                    </div>
                                </button>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-dynamic-component>
