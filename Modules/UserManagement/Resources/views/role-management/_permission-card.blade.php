{{-- One permission switch on the role form. Expects $permission, $action, $title, $description and $checked. --}}
<label for="perm-{{ $permission->id }}" title="{{ $permission->name }}"
    class="role-card flex h-full cursor-pointer items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white px-4 py-3 transition-[border-color,background-color,box-shadow] duration-300 hover:border-gray-300 hover:shadow-theme-xs dark:border-gray-800 dark:bg-white/[0.02] dark:hover:border-gray-700 [&.is-on]:border-brand-300 [&.is-on]:bg-brand-50/50 dark:[&.is-on]:border-brand-500/40 dark:[&.is-on]:bg-brand-500/10 [&.role-perm-auto]:ring-4 [&.role-perm-auto]:ring-brand-500/25">
    <span class="flex min-w-0 flex-col">
        <span class="text-sm font-medium text-foreground">{{ $title }}</span>
        <span class="truncate text-xs text-muted-foreground">{{ $description }}</span>
    </span>
    <span class="relative inline-flex shrink-0">
        <input type="checkbox" class="js-perm peer sr-only" role="switch" name="permission[]"
            id="perm-{{ $permission->id }}" value="{{ $permission->id }}" data-action="{{ $action }}"
            @checked(in_array($permission->id, $checked, true))>
        <span aria-hidden="true" class="h-[1.15rem] w-8 rounded-full bg-input shadow-theme-xs transition-colors peer-checked:bg-primary peer-focus-visible:ring-[3px] peer-focus-visible:ring-ring/50 dark:bg-input/80"></span>
        <span aria-hidden="true" class="pointer-events-none absolute top-[1.2px] left-[1.2px] size-4 rounded-full bg-background transition-transform peer-checked:translate-x-[13.6px] dark:bg-foreground dark:peer-checked:bg-primary-foreground"></span>
    </span>
</label>
