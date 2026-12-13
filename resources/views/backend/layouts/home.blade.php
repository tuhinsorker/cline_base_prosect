@extends('backend.layouts.app')
@section('title', __('language.dashboard'))
@section('content')
    <x-page-header :title="__('language.dashboard')" :breadcrumbs="[]" />

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 xl:grid-cols-4">
        <x-stat-card :label="__('Total Users')" :value="number_format($summary['totalUsers'])" icon="users" :hint="__('All accounts')" />
        <x-stat-card :label="__('Active Users')" :value="number_format($summary['activeUsers'])" icon="check-circle" tone="success" :hint="__('Can sign in')" />
        <x-stat-card :label="__('Roles')" :value="number_format($summary['totalRoles'])" icon="shield" tone="warning" :hint="__('Access roles')" />
        <x-stat-card :label="__('New Today')" :value="number_format($summary['todayNewUsers'])" icon="user-plus" :hint="__('Accounts created today')" />
    </div>

    <x-card class="mt-4 md:mt-6" :title="__('New Registrations')" :subtitle="__('Users registered per day, last 15 days')">
        <x-slot:actions>
            <span class="text-sm text-muted-foreground">{{ __('Total') }}: <strong id="registrationTotal" class="text-foreground">-</strong></span>
        </x-slot:actions>
        <div id="registrationChart" class="-ml-4 min-h-[300px]"></div>
    </x-card>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js"></script>
    <script>
        $(function () {
            $.getJSON(@js(route('registrationchart'))).done(function (table) {
                const rows = table.slice(1);
                const values = rows.map(r => Number(r[1]) || 0);
                $('#registrationTotal').text(values.reduce((a, b) => a + b, 0));

                const dark = document.documentElement.classList.contains('dark');
                const muted = dark ? '#A1A1A1' : '#737373';
                new ApexCharts(document.querySelector('#registrationChart'), {
                    chart: { type: 'area', height: 300, fontFamily: 'Geist, sans-serif', toolbar: { show: false }, background: 'transparent' },
                    series: [{ name: @js(__('Registration')), data: values }],
                    xaxis: { categories: rows.map(r => r[0].slice(0, 5)), axisBorder: { show: false }, axisTicks: { show: false }, labels: { style: { colors: muted } } },
                    yaxis: { min: 0, forceNiceScale: true, labels: { formatter: v => Math.round(v), style: { colors: muted } } },
                    colors: [dark ? '#E5E5E5' : '#171717'],
                    stroke: { curve: 'smooth', width: 2 },
                    fill: { type: 'gradient', gradient: { opacityFrom: dark ? 0.3 : 0.18, opacityTo: 0 } },
                    dataLabels: { enabled: false },
                    grid: { borderColor: dark ? 'rgba(255,255,255,0.1)' : '#E5E5E5', strokeDashArray: 4, yaxis: { lines: { show: true } } },
                    theme: { mode: dark ? 'dark' : 'light' },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                }).render();
            });
        });
    </script>
@endpush
