@php
    $themeRoute = Auth::check() ? route('theme.update') : null;
@endphp

<button type="button"
        x-data="{
            theme: currentTheme(),
            toggle() {
                this.theme = this.theme === 'dark' ? 'light' : 'dark';
                window.applyTheme(this.theme);

                const url = this.$el.dataset.themeRoute;
                if (!url) return;

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify({ theme: this.theme }),
                }).catch(() => {});
            }
        }"
        x-on:theme-changed.window="theme = $event.detail.theme"
        x-on:click="toggle()"
        data-theme-route="{{ $themeRoute }}"
        :aria-label="theme === 'dark' ? 'Aktifkan light mode' : 'Aktifkan dark mode'"
        :title="theme === 'dark' ? 'Light mode' : 'Dark mode'"
        x-cloak
        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/[0.08] bg-white/[0.04] text-slate-300 ring-1 ring-white/[0.08] transition-all duration-200 hover:bg-white/[0.08] hover:text-indigo-300 focus:outline-none">
    <svg x-show="theme === 'dark'" class="h-4 w-4" fill="none" stroke="currentColor"
         viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M12 3v2.25m0 13.5V21m9-9h-2.25M5.25 12H3m15.364-6.364l-1.591 1.591M7.227 16.773l-1.591 1.591m0-13.728l1.591 1.591m9.546 9.546l1.591 1.591M12 8.25a3.75 3.75 0 100 7.5 3.75 3.75 0 000-7.5z" />
    </svg>
    <svg x-show="theme === 'light'" class="h-4 w-4" fill="none" stroke="currentColor"
         viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true" style="display: none;">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M20.354 15.354A9 9 0 018.646 3.646 9 9 0 1020.354 15.354z" />
    </svg>
</button>
