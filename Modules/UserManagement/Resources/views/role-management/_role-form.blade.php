{{--
    Shared role form for create and edit, used inside the role-list modal and on the full pages.
    Expects: $permissionGroups, $copySources, $selected, and optionally $role / $isProtected / $inModal.
    State classes set by roleAddEdit.js: .active (module), .is-partial / .is-full (count), .is-on / .role-perm-auto (card).
--}}
@php
    $role = $role ?? null;
    $isProtected = $isProtected ?? false;
    $inModal = $inModal ?? false;
    $checked = collect(old('permission', $selected))->map(fn ($id) => (int) $id)->all();
    // View first: it's what every other action builds on.
    $actionOrder = ['read', 'create', 'update', 'delete'];
@endphp

<form id="roleForm" action="{{ $role ? route('role.update') : route('role.store') }}" method="POST"
    novalidate data-in-modal="{{ $inModal ? 1 : 0 }}"
    data-confirm-copy="{{ __('language.copy_replace_confirm') }}"
    data-error-empty="{{ __('language.select_at_least_one_permission') }}"
    data-error-name="{{ __('validation.required', ['attribute' => __('language.role_name')]) }}">
    @csrf
    @if ($role)
        <input type="hidden" name="role_id" value="{{ $role->id }}">
    @endif

    <div class="p-5 sm:p-6">
        {{-- Role details --}}
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="roleName" class="form-label">{{ __('language.role_name') }}<span class="text-red-500"> *</span></label>
                <input type="text" id="roleName" name="name" maxlength="100" required autocomplete="off"
                    @class(['form-input', 'is-invalid' => $errors->has('name'), 'bg-muted' => $isProtected])
                    value="{{ old('name', $role?->name) }}"
                    placeholder="{{ __('language.role_name_placeholder') }}" @readonly($isProtected)>
                <span class="form-error" data-error-for="name">@error('name'){{ $message }}@enderror</span>
                @if ($isProtected)
                    <span class="form-hint inline-flex items-center gap-1"><x-icon name="lock" class="size-3.5" />{{ __('language.protected_role_name_hint') }}</span>
                @endif
            </div>
            <div>
                <label for="roleDescription" class="form-label">{{ __('language.description') }}</label>
                <input type="text" id="roleDescription" name="description" maxlength="255"
                    @class(['form-input', 'is-invalid' => $errors->has('description')])
                    value="{{ old('description', $role?->description) }}"
                    placeholder="{{ __('language.role_description_placeholder') }}">
                <span class="form-error" data-error-for="description">@error('description'){{ $message }}@enderror</span>
            </div>
        </div>

        {{-- Toolbar --}}
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">
            <label for="selectAll" class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-medium text-gray-700 select-none dark:text-gray-300">
                <input type="checkbox" id="selectAll" class="form-check">
                {{ __('language.select_all_permissions') }}
                <span class="font-normal text-muted-foreground">(<span class="js-selected-count">0</span> / <span class="js-total-count">0</span>)</span>
            </label>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                @if ($copySources->isNotEmpty())
                    <select id="copyFromRole" class="form-select w-full sm:w-48" aria-label="{{ __('language.copy_from_role') }}">
                        <option value="">{{ __('language.copy_from_role') }}</option>
                        @foreach ($copySources as $source)
                            <option value="{{ $source['id'] }}" data-permissions='@json($source['permissions'])'>{{ $source['name'] }}</option>
                        @endforeach
                    </select>
                @endif
                <div class="relative w-full sm:w-56">
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-gray-400" />
                    <input type="search" id="permissionSearch" class="form-input pl-10"
                        placeholder="{{ __('language.search_permission') }}" autocomplete="off">
                </div>
            </div>
        </div>
        <p class="mt-2 mb-4 inline-flex items-center gap-1.5 text-xs text-muted-foreground">
            <x-icon name="info" class="size-4 shrink-0" />{{ __('language.permission_help') }}
        </p>

        <div @class(['alert alert-error mb-4', 'hidden' => !$errors->has('permission')]) role="alert" data-error-alert="permission">
            @error('permission'){{ $message }}@enderror
        </div>

        {{-- Module list (left) and the selected module's permissions (right) --}}
        <div class="flex flex-col border-t border-gray-100 md:h-[clamp(280px,calc(100vh-430px),440px)] md:flex-row dark:border-gray-800">
            <div class="max-h-56 shrink-0 overflow-y-auto border-b border-gray-100 py-3 md:max-h-none md:w-52 md:border-r md:border-b-0 md:pr-2 dark:border-gray-800">
                <div class="px-3 pb-2 text-xs font-medium tracking-wider text-gray-400 uppercase">{{ __('language.modules') }}</div>
                <div class="flex flex-col gap-0.5" role="tablist" aria-orientation="vertical">
                    @foreach ($permissionGroups as $group)
                        <button type="button" role="tab" @class(['role-module flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-sm text-gray-700 transition hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5 [&.active]:bg-brand-50 [&.active]:font-medium [&.active]:text-brand-600 dark:[&.active]:bg-brand-500/15 dark:[&.active]:text-brand-400', 'active' => $loop->first])
                            id="roleModuleTab-{{ $loop->index }}" data-panel="#roleModule-{{ $loop->index }}"
                            aria-controls="roleModule-{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                            <span class="truncate">{{ $group['label'] }}</span>
                            <span class="js-group-count min-w-9 shrink-0 rounded-full bg-gray-100 px-2 py-0.5 text-center text-xs font-medium text-gray-500 dark:bg-white/5 dark:text-gray-400 [&.is-full]:bg-primary [&.is-full]:text-primary-foreground [&.is-partial]:bg-amber-50 [&.is-partial]:text-amber-600 dark:[&.is-partial]:bg-amber-500/15 dark:[&.is-partial]:text-amber-400">0</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="role-picker-panels min-w-0 grow overflow-y-auto py-4 md:pl-5">
                @forelse ($permissionGroups as $group)
                    <section @class(['hidden' => !$loop->first]) id="roleModule-{{ $loop->index }}"
                        role="tabpanel" aria-labelledby="roleModuleTab-{{ $loop->index }}" data-group>
                        <header class="mb-4 flex items-start justify-between gap-4 border-b border-gray-100 pb-4 dark:border-gray-800">
                            <div>
                                <h4 class="font-semibold text-foreground">{{ $group['label'] }}</h4>
                                <p class="mt-0.5 text-xs text-muted-foreground">{{ __('language.role_module_hint') }}</p>
                            </div>
                            <label for="groupToggle-{{ $loop->index }}" class="inline-flex shrink-0 cursor-pointer items-center gap-2 text-sm text-gray-700 select-none dark:text-gray-300">
                                <input type="checkbox" class="form-check js-group-toggle" id="groupToggle-{{ $loop->index }}">
                                {{ __('language.select_all') }}
                            </label>
                        </header>

                        <div class="space-y-5">
                            @foreach ($group['rows'] as $row)
                                @php $rowId = 'roleRow-' . $loop->parent->index . '-' . $loop->index; @endphp
                                <div class="js-perm-row"
                                    data-search="{{ \Illuminate\Support\Str::lower(implode(' ', [$group['label'], ...$row['parents'], $row['label']])) }}">
                                    {{-- A module with sub-menus gets a heading per menu --}}
                                    @if (count($group['rows']) > 1)
                                        <div class="mb-2.5 flex items-center justify-between gap-3">
                                            <div class="text-sm">
                                                <span class="font-medium text-foreground">{{ $row['label'] }}</span>
                                                @if ($row['depth'] > 1)
                                                    <span class="ml-1 text-xs text-muted-foreground">{{ implode(' › ', array_slice($row['parents'], 1)) }}</span>
                                                @endif
                                            </div>
                                            <label for="{{ $rowId }}" class="inline-flex cursor-pointer items-center gap-2 text-xs text-gray-500 select-none dark:text-gray-400">
                                                <input type="checkbox" class="form-check js-row-toggle" id="{{ $rowId }}">
                                                {{ __('language.all') }}
                                            </label>
                                        </div>
                                    @endif

                                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                                        @foreach ($actionOrder as $action)
                                            @php $permission = $row['actions'][$action] ?? null; @endphp
                                            @if ($permission)
                                                @include('usermanagement::role-management._permission-card', [
                                                    'permission' => $permission,
                                                    'action' => $action,
                                                    'title' => __('language.perm_' . $action),
                                                    'description' => __('language.perm_' . $action . '_desc', ['menu' => $row['label']]),
                                                ])
                                            @endif
                                        @endforeach

                                        {{-- Permissions added by hand that don't follow the {action}_{menu} naming --}}
                                        @foreach ($row['extra'] as $permission)
                                            @include('usermanagement::role-management._permission-card', [
                                                'permission' => $permission,
                                                'action' => 'extra',
                                                'title' => \Illuminate\Support\Str::headline($permission->name),
                                                'description' => $permission->name,
                                            ])
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @empty
                    <x-empty-state :title="__('language.empty_data')" />
                @endforelse

                <div id="permissionNoResults" class="hidden py-12 text-center text-sm text-muted-foreground">
                    <x-icon name="search" class="mx-auto mb-2 size-6" />{{ __('language.no_menu_match') }}
                </div>
            </div>
        </div>
    </div>

    <div @class([
        'flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-5 py-4 sm:px-6 dark:border-gray-800',
        'sticky bottom-0 z-10 rounded-b-2xl bg-white shadow-[0_-4px_12px_rgba(16,24,40,0.06)] dark:bg-gray-900' => !$inModal,
    ])>
        <span class="text-sm text-muted-foreground">
            <strong class="js-selected-count text-foreground">0</strong> {{ __('language.permissions_selected') }}
        </span>
        <div class="flex gap-3">
            @if ($inModal)
                <x-button type="button" variant="outline" class="js-role-modal-close">{{ __('language.cancel') }}</x-button>
            @else
                <x-button :href="route('role.list')" variant="outline">{{ __('language.cancel') }}</x-button>
            @endif
            <x-button>
                <span class="js-submit-label inline-flex items-center gap-2"><x-icon name="check" class="size-5" />{{ $role ? __('language.update_role') : __('language.create_role') }}</span>
                <span class="js-submit-loading hidden items-center gap-2"><span class="spinner size-4 text-current"></span>{{ __('language.please_wait') }}</span>
            </x-button>
        </div>
    </div>
</form>
