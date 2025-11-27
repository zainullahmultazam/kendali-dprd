<x-filament-panels::page.simple>
    {{-- ========================= --}}
    {{--  JUDUL UTAMA CUSTOM      --}}
    {{-- ========================= --}}
    <x-slot name="header">
        <h1 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">
            MASUK KE WEB KENDALI DPRD
        </h1>
    </x-slot>

    @if (filament()->hasRegistration())
        <x-slot name="subheading">
            {{-- Ubah teks terjemahan bawaan Filament --}}
            Belum punya akun?

            {{ $this->registerAction }}
        </x-slot>
    @endif

    {{-- HOOK SEBELUM FORM LOGIN --}}
    {{ \Filament\Support\Facades\FilamentView::renderHook(
        \Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
        scopes: $this->getRenderHookScopes()
    ) }}

    {{-- FORM LOGIN --}}
    <x-filament-panels::form id="form" wire:submit="authenticate">
        {{ $this->form }}

        <x-filament-panels::form.actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />
    </x-filament-panels::form>

    {{-- HOOK SETELAH FORM LOGIN --}}
    {{ \Filament\Support\Facades\FilamentView::renderHook(
        \Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
        scopes: $this->getRenderHookScopes()
    ) }}
</x-filament-panels::page.simple>
