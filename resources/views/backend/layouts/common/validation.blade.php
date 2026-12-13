{{-- All validation errors in one alert, for forms that do not show them per field --}}
@if ($errors->any())
    <x-alert variant="error" dismissible class="mb-5">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </x-alert>
@endif
