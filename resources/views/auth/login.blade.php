<x-layouts.app title="Sign In | iKarga — Powered by USIntellix">
    <main id="main-content" class="flex min-h-screen items-center justify-center bg-bg-canvas px-4 py-12">
        <div class="w-full max-w-md rounded-xl border border-border-subtle bg-bg-surface p-8 shadow-sm">
            <div class="flex items-center justify-between">
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/ikarga-mark.png') }}"
                        alt="iKarga logo"
                        width="40"
                        height="40"
                        class="h-10 w-10 object-contain"
                    >
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-lg font-extrabold tracking-tight text-text-primary">iKarga</span>
                        <span class="mt-0.5 text-[11px] font-medium text-text-secondary">Powered by USIntellix</span>
                    </span>
                </a>
                <x-ui.theme-toggle />
            </div>

            <h1 class="mt-6 font-display text-2xl font-extrabold text-text-primary">Sign in to your portal</h1>
            <p class="mt-1.5 text-sm text-text-secondary">
                Access Station Partner Console, Fleet Operator Portal, or Institutional Pilot Analytics.
            </p>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-md border border-status-danger/40 bg-status-danger/10 p-3.5 text-xs text-status-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        autofocus
                        value="{{ old('email') }}"
                        placeholder="manager@ikarga.ph"
                        class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="••••••••"
                        class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                    >
                </div>

                <label class="flex items-center gap-2 text-xs text-text-secondary">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-border-subtle text-brand-primary">
                    <span>Keep me signed in on this device</span>
                </label>

                <button
                    type="submit"
                    class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-md bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                >
                    <span>Sign In</span>
                    <x-lucide-arrow-right class="h-4 w-4" aria-hidden="true" />
                </button>
            </form>

            <div class="mt-6 flex items-center justify-between border-t border-border-subtle pt-4 text-xs text-text-secondary">
                <a href="{{ route('register') }}" class="font-semibold text-brand-primary hover:underline">Create an account</a>
                <a href="{{ route('landing') }}" class="hover:text-text-primary hover:underline">Back to Home</a>
            </div>
        </div>
    </main>
</x-layouts.app>
