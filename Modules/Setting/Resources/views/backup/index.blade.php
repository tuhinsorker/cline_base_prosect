@extends('backend.layouts.app')
@section('title', __('Database Backup'))

@use('Modules\Setting\Services\DatabaseBackup')
@php
    $ageHours = $latest ? $latest['created_at']->diffInHours(now()) : null;
    $health = $latest === null ? 'error' : ($ageHours < 24 ? 'success' : ($ageHours < 24 * 7 ? 'warning' : 'error'));
    $newBackup = session('new_backup');
@endphp

@section('content')
    <x-page-header :title="__('Database Backup')" :breadcrumbs="[['label' => __('Settings')], ['label' => __('Database Backup')]]">
        @can('create_database_backup')
            <x-slot:actions>
                <form method="POST" action="{{ route('backup.store') }}" id="bk-create-form">
                    @csrf
                    <x-button variant="success" size="sm" icon="database">{{ __('Create backup now') }}</x-button>
                </form>
            </x-slot:actions>
        @endcan
    </x-page-header>

    {{-- At a glance --}}
    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
        @if ($latest)
            <x-stat-card :label="__('Last backup')" :value="$latest['created_at']->diffForHumans()" :hint="$latest['created_at']->format('d M Y, h:i A')"
                :icon="$health === 'success' ? 'check-circle' : 'warning'" :tone="$health" />
        @else
            <x-stat-card :label="__('Last backup')" :value="__('Never')" :hint="__('Create the first backup now.')" icon="warning" tone="error" />
        @endif

        <x-stat-card :label="__('Backups on the server')" :value="$files->count()" icon="database"
            :hint="__(':size in total', ['size' => DatabaseBackup::humanSize($totalSize)])" />

        @if ($schedule === 'off')
            <x-stat-card :label="__('Automatic backup')" :value="__('Off')" icon="calendar" tone="warning" :hint="__('Turn on with DB_BACKUP_SCHEDULE=daily in .env')" />
        @else
            <x-stat-card :label="__('Automatic backup')" icon="calendar" tone="success"
                :value="($schedule === 'daily' ? __('Every day') : __('Every Friday')) . ', ' . \Illuminate\Support\Carbon::createFromFormat('H:i', config('setting.db_backup.time'))->format('h:i A')"
                :hint="__('Keeps the newest :count backups', ['count' => $keep])" />
        @endif
    </div>

    @if ($health !== 'success')
        <x-alert :variant="$health" class="mb-6">
            {{ $latest ? __('The last backup is more than a day old.') : __('There is no backup yet.') }}
            @can('create_database_backup')
                {{ __('Press "Create backup now" to take one: it takes only a few seconds.') }}
            @endcan
        </x-alert>
    @endif

    {{-- The backups --}}
    <x-card :title="__('Backups')" :subtitle="__('Stored outside the website folder; only this page can reach them.')" :padding="false" class="mb-6">
        @if ($files->isEmpty())
            <x-empty-state icon="database" :title="__('No backups yet')" :text="__('A backup is one file with every table and record of the database.')">
                @can('create_database_backup')
                    <x-button variant="success" icon="database" form="bk-create-form" class="mt-5">{{ __('Create the first backup') }}</x-button>
                @endcan
            </x-empty-state>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Backup file') }}</th>
                            <th>{{ __('Created') }}</th>
                            <th class="text-right">{{ __('Size') }}</th>
                            <th class="text-right">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($files as $file)
                            @php $isNew = $file['name'] === $newBackup; @endphp
                            <tr @class(['bg-green-50/60 dark:bg-green-500/5' => $isNew])>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <x-icon name="document" class="size-5 shrink-0 text-green-600 dark:text-green-500" />
                                        <span class="font-mono text-[13px] break-all text-foreground">{{ $file['name'] }}</span>
                                        @if ($isNew)<x-badge variant="success">{{ __('New') }}</x-badge>@endif
                                    </div>
                                </td>
                                <td>
                                    <span class="text-foreground">{{ $file['created_at']->format('d M Y, h:i A') }}</span>
                                    <p class="text-xs text-muted-foreground">{{ $file['created_at']->diffForHumans() }}</p>
                                </td>
                                <td class="text-right whitespace-nowrap">{{ DatabaseBackup::humanSize($file['size']) }}</td>
                                <td class="text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <x-button :href="route('backup.download', $file['name'])" :variant="$isNew ? 'success' : 'outline'" size="sm" icon="download">{{ __('Download') }}</x-button>
                                        @can('delete_database_backup')
                                            <form method="POST" action="{{ route('backup.delete', $file['name']) }}" class="bk-delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <x-button variant="soft-danger" size="sm" icon="trash" iconOnly :title="__('Delete')" />
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>

    {{-- Good practice and restore --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-card>
            <h4 class="flex items-center gap-2 font-semibold text-foreground">
                <x-icon name="shield" class="size-5 text-green-600 dark:text-green-500" />{{ __('Keep backups safe') }}
            </h4>
            <ul class="mt-3 list-disc space-y-1.5 pl-5 text-sm text-foreground">
                <li>{{ __('Download a backup regularly and keep a copy off this server (Google Drive, an external disk).') }}</li>
                <li>{{ __('Backups hold patient data: store them where only trusted people can open them.') }}</li>
                <li>{{ __('Take a backup before every update of the software.') }}</li>
            </ul>
        </x-card>
        <x-card>
            <h4 class="flex items-center gap-2 font-semibold text-foreground">
                <x-icon name="refresh" class="size-5 text-brand-500" />{{ __('How to restore a backup') }}
            </h4>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('Restoring replaces the data, so it is done by a technical person, not from this page:') }}</p>
            <ol class="mt-2 list-decimal space-y-1.5 pl-5 text-sm text-foreground">
                <li>{{ __('Create a new, empty database.') }}</li>
                <li>{{ __('phpMyAdmin: Import, choose the .sql.gz file, Go.') }}</li>
                <li>{{ __('Or on the server:') }} <code class="rounded bg-gray-100 px-1.5 py-0.5 text-xs text-pink-600 dark:bg-white/5 dark:text-pink-400">gunzip &lt; {{ $latest['name'] ?? 'backup.sql.gz' }} | mysql -u USER -p DATABASE</code></li>
                <li>{{ __('Point DB_DATABASE in .env to it.') }}</li>
            </ol>
        </x-card>
    </div>

    <div id="bk-busy" role="status" aria-live="polite" class="fixed inset-0 z-[99999] hidden items-center justify-center bg-white/85 text-center backdrop-blur-sm dark:bg-gray-950/85">
        <div>
            <span class="spinner mx-auto mb-4 block size-12"></span>
            <h5 class="text-lg font-semibold text-foreground">{{ __('Creating the backup...') }}</h5>
            <p class="mt-1 text-sm text-muted-foreground">{{ __('This takes a few seconds. Please keep this page open.') }}</p>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(function () {
            var form = document.getElementById('bk-create-form');
            if (form) {
                form.addEventListener('submit', function () {
                    var busy = document.getElementById('bk-busy');
                    busy.classList.remove('hidden');
                    busy.classList.add('flex');
                    document.querySelectorAll('button[form="bk-create-form"], #bk-create-form button').forEach(function (b) { b.disabled = true; });
                });
            }

            document.querySelectorAll('.bk-delete-form').forEach(function (f) {
                f.addEventListener('submit', function (e) {
                    if (f.dataset.ok) { return; }
                    e.preventDefault();
                    window.confirmAction({
                        text: @json(__('Delete this backup for good? Download it first if you may need it.')),
                        confirm: @json(__('Yes, delete')),
                        cancel: @json(__('Cancel')),
                    }).then(function (ok) {
                        if (ok) { f.dataset.ok = '1'; f.submit(); }
                    });
                });
            });
        });
    </script>
@endpush
