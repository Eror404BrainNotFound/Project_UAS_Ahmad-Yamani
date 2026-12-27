@props(['q' => '', 'placeholder' => 'Cari data...', 'action' => null, 'reset' => null])

<form method="GET" action="{{ $action ?? url()->current() }}" class="flex flex-wrap items-center gap-gutter-sm" role="search">
    <label class="relative flex min-w-0 flex-1 items-center sm:max-w-xs">
        <span class="sr-only">Cari</span>
        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-lg text-on-surface-variant" aria-hidden="true">search</span>
        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="{{ $placeholder }}"
            class="field-icon !py-2"
        >
    </label>
    <button type="submit" class="btn-primary !px-4 !py-2">Cari</button>
    @if ($q !== '')
        <a href="{{ $reset ?? url()->current() }}" class="btn-outline !px-4 !py-2">Reset</a>
    @endif
</form>
