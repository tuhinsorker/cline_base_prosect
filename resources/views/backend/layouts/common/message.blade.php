{{--
    Flash messages: session('success' | 'fail' | 'update' | 'warning'). The admin layout includes this on every page.
    They show as a toast in the top-right corner (toastr, styled in resources/css/app.css).
--}}
@php
    $flashes = ['success' => 'success', 'fail' => 'error', 'update' => 'info', 'warning' => 'warning'];
    $toasts = collect($flashes)->filter(fn ($type, $key) => session($key))->map(fn ($type, $key) => ['type' => $type, 'message' => e(session($key))])->values();
@endphp
@if ($toasts->isNotEmpty())
    @push('js')
        <script>
            @js($toasts).forEach(function (t) { toastr[t.type](t.message); });
        </script>
    @endpush
@endif
