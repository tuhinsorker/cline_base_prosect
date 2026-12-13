# Backend UI guide (shadcn/ui look)

How the admin panel is put together, and how to add a new module page that looks like the rest.
The look follows shadcn/ui (neutral colours, Geist font), built with Tailwind CSS v4 and Alpine.js on Blade, with light and dark modes.

## 1. Stack and build

| Part | Where |
|---|---|
| Tailwind v4 theme, utilities and component classes | `resources/css/app.css` |
| Alpine, modals and `confirmAction()` | `resources/js/app.js` |
| jQuery, DataTables, Select2, SweetAlert2, Toastr (classic scripts) | `public/assets/vendor/` |
| Logos, favicon, default avatar | `public/assets/images/` |
| Blade components (`<x-...>`) | `resources/views/components/` |
| Layouts | `resources/views/backend/layouts/` |
| Sidebar menu | `config/sidebar.php` |

```bash
npm install
npm run dev      # while working (hot reload)
npm run build    # before committing / deploying: writes public/build
```

Tailwind only generates the classes it finds in the files listed under `@source` in `app.css`
(views, `Modules/`, `app/`, `config/sidebar.php`). A class built in a new
folder must be added there. Do not build class names by string concatenation (`'text-' . $color`):
write the full class name so Tailwind can see it.

The app is served from the project root, so assets are under `public/`: use `asset('public/...')`.
`@vite` adds the prefix by itself.

## 2. A page

```blade
@extends('backend.layouts.app')
@section('title', __('Patients'))

@section('content')
    <x-page-header :title="__('Patients')" :breadcrumbs="[['label' => __('Clinic')], ['label' => __('Patients')]]">
        <x-slot:actions>
            @can('create_patient')
                <x-button icon="plus" data-modal-open="#patientModal">{{ __('Add Patient') }}</x-button>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <x-card :padding="false">
        {!! $dataTable->table(['class' => 'table w-full'], true) !!}
    </x-card>
@endsection

@push('js')
    {!! $dataTable->scripts() !!}
@endpush
```

`@push('css')` adds styles to the head, `@push('js')` adds scripts after jQuery, DataTables and the
app script, so `$`, `Swal`, `toastr`, `Modal` and `confirmAction` are all ready there.

Guest pages (login, password reset) extend `backend.layouts.auth` instead.

## 3. Components

Every component file starts with a usage comment. The common ones:

| Component | Example |
|---|---|
| Page title + breadcrumb | `<x-page-header :title="__('Users')" />` |
| Card | `<x-card title="..." subtitle="...">` with optional `actions` and `footer` slots; `:padding="false"` for tables |
| Button | `<x-button variant="outline" size="sm" icon="plus" href="...">` variants: primary, outline, danger, success, ghost, soft-primary, soft-success, soft-danger |
| Text input | `<x-input name="email" type="email" :label="__('Email')" required />` (a password input gets a show/hide eye) |
| Select | `<x-select name="role_id" :options="$roles->pluck('name','id')" :selected="$id" class="select2" />` |
| Textarea | `<x-textarea name="address" rows="4" />` |
| Checkbox / radios | `<x-checkbox name="is_active" />`, `<x-radio-group name="status" :options="[1 => 'On', 0 => 'Off']" />` |
| Image with preview | `<x-image-upload name="logo" :src="..." />` |
| Modal | `<x-modal id="userModal" :title="..." size="lg">` with a `footer` slot |
| Badge | `<x-badge variant="success">Active</x-badge>` |
| Alert | `<x-alert variant="warning">...</x-alert>` |
| KPI card | `<x-stat-card :label="..." :value="..." icon="users" />` |
| Empty list | `<x-empty-state icon="users" :title="..." />` |
| Icon | `<x-icon name="users" class="size-5" />` |

Form fields take their value from `old()` first and show their validation error by themselves.
Any extra attribute (`placeholder`, `x-model`, `readonly` ...) goes onto the real input.

Plain CSS classes are there for markup the components do not cover: `btn btn-primary`,
`form-label`, `form-input`, `form-select`, `card`, `badge badge-success`, `table-wrap` + `table`,
`alert alert-error`, `spinner`.

### Icons

`resources/views/components/icon.blade.php` holds a map of Heroicons outline paths. To add one, copy
the `<path d="...">` of a 24x24 outline icon from heroicons.com into `$paths` under a new name.

### Colours and dark mode

The colours are shadcn/ui's semantic tokens, defined once in `app.css` for light and dark mode.
Use them and the page works in dark mode with no `dark:` classes:

| Token | Use |
|---|---|
| `bg-background`, `text-foreground` | page background and main text |
| `bg-card`, `text-card-foreground` | cards |
| `bg-popover` | dropdowns, menus |
| `bg-primary`, `text-primary-foreground` | main buttons, selected items (near black in light mode, near white in dark mode) |
| `bg-secondary`, `bg-muted`, `bg-accent` | soft backgrounds, hover states |
| `text-muted-foreground` | secondary text, hints, table headers |
| `border-border`, `border-input` | borders, form fields |
| `ring-ring` | focus rings |
| `text-destructive`, `bg-destructive` | delete, errors |

```html
<div class="rounded-xl border border-border bg-card p-6 shadow-theme-xs">
    <h3 class="font-semibold text-foreground">...</h3>
    <p class="text-sm text-muted-foreground">...</p>
</div>
```

`gray-*` is Tailwind's neutral scale, so plain `gray-*` classes also match. `brand-*` is kept so older
markup still works: `brand-500` is the primary colour. Status colours (green, amber, red) stay in colour.

To give a project its own accent colour, change `--primary` (and `--ring`) in the `:root` and `.dark`
blocks at the top of `app.css`. Every button, switch and checkbox follows.

### Font

Geist (headings and text), Geist Mono (numbers, codes) and Noto Sans Bengali for Bangla, loaded from
Google Fonts in `backend/layouts/partials/head.blade.php`.

## 4. Modals and AJAX forms

```blade
<x-modal id="patientModal" :title="__('Add Patient')">
    <form id="patientForm" class="space-y-4">
        <x-input name="name" :label="__('Name')" required />
    </form>
    <x-slot:footer>
        <x-button variant="outline" type="button" data-modal-close>{{ __('Cancel') }}</x-button>
        <x-button form="patientForm">{{ __('Save') }}</x-button>
    </x-slot:footer>
</x-modal>
```

- Open: `data-modal-open="#patientModal"`, `Modal.open('#patientModal')` or `$('#patientModal').modal('show')`.
- Close: `data-modal-close`, `Modal.close(...)`, or Esc (unless the modal is `static`).
- Old Bootstrap attributes (`data-bs-toggle="modal"`, `data-bs-dismiss="modal"`) and the
  `shown.bs.modal` / `hidden.bs.modal` events still work.
- Validation errors from an AJAX call go into `.error_<field>` under each `<x-input>`.
- Ask before deleting:

```js
confirmAction({ title: 'Delete this patient?', confirm: 'Delete', danger: true })
    .then(ok => { if (ok) { /* $.ajax(...) */ } });
```

Messages: `toastr.success('Saved')` in JS, `Toastr::success('Saved')` in a controller before a redirect.

## 5. Tables (yajra DataTables)

Defaults are set once in `backend/layouts/partials/scripts.blade.php` (layout, search box,
processing spinner, page size), so a DataTable class does not need `->dom()` or style options.
HTML a DataTable column returns (status, actions) should use the same classes as the views:

```php
->addColumn('status', fn ($row) => $row->is_active
    ? '<span class="badge badge-success">Active</span>'
    : '<span class="badge badge-gray">Inactive</span>')
->addColumn('action', fn ($row) => view('patient::partials.actions', ['row' => $row])->render())
```

Keep action buttons small: `btn btn-sm btn-icon btn-soft-primary` (edit) and
`btn btn-sm btn-icon btn-soft-danger` (delete), each with an `<x-icon>`.

## 6. Adding a module: checklist

1. `php artisan module:make Patient`. Use the PHP 8.5 exe from Laragon, since the PATH php has no zip.
2. Routes in `Modules/Patient/Routes/web.php`, inside the `auth` group, with `permission:` middleware.
3. Views extend `backend.layouts.app` and use the components above.
4. Permissions: add the menu to `database/seeders/data/per_menus.json`, its `read_/create_/update_/delete_`
   rows to `permissions.json`, and give them to the roles in `role_has_permissions.json`.
   Then run `php artisan db:seed --class=AccessControlSeeder`. It only adds what is missing.
   Super Admin passes every check anyway.
5. Sidebar: add an item to `config/sidebar.php` (keys are explained at the top of that file). The
   sidebar only hides links: every route still needs its own permission check.
6. `npm run build`, then check the page in light mode, dark mode and on a phone width.

## 7. Settings that change the look

Settings → Application holds the title, logos (full, sidebar, collapsed), favicon and footer text.
With no custom logo uploaded, the default logos in `public/assets/images/` are used, including a
white version for dark mode.
