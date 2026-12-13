{{-- Flash messages: session('success' | 'fail' | 'update' | 'warning'). The admin layout includes this on every page. --}}
@php
    $flashes = ['success' => 'success', 'fail' => 'error', 'update' => 'info', 'warning' => 'warning'];
@endphp
@foreach ($flashes as $key => $variant)
    @if (session($key))
        <x-alert :variant="$variant" dismissible class="mb-5">{{ session($key) }}</x-alert>
    @endif
@endforeach
