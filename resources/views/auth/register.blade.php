<x-layouts.app title="Create Account | iKarga — Powered by USIntellix">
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

            <h1 class="mt-6 font-display text-2xl font-extrabold text-text-primary">Create your iKarga account</h1>
            <p class="mt-1.5 text-sm text-text-secondary">
                Track personal refuel savings, report verified pump prices, and earn driver reward points.
            </p>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-md border border-status-danger/40 bg-status-danger/10 p-3.5 text-xs text-status-danger">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">
                        Full Name <span class="text-status-danger" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        autofocus
                        autocomplete="name"
                        value="{{ old('name') }}"
                        placeholder="Juan Dela Cruz"
                        class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                    >
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">
                        Email Address <span class="text-status-danger" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        autocomplete="email"
                        value="{{ old('email') }}"
                        placeholder="juan@example.ph"
                        class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">
                        Password <span class="text-status-danger" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimum 8 characters"
                        class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-text-secondary">
                        Confirm Password <span class="text-status-danger" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Re-enter password"
                        class="min-h-11 w-full rounded-md border border-border-subtle bg-bg-canvas px-3.5 py-2.5 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
                    >
                </div>

                <label class="flex items-start gap-2.5 text-xs leading-relaxed text-text-secondary">
                    <input
                        type="checkbox"
                        name="privacy_accepted"
                        value="1"
                        required
                        class="mt-1 h-4 w-4 rounded border-border-subtle text-brand-primary"
                    >
                    <span>
                        I agree to the
                        <a href="{{ route('legal.terms') }}" class="font-semibold text-brand-primary hover:underline">Terms of Service</a>
                        and explicitly consent to personal data processing under the
                        <a href="{{ route('legal.privacy') }}" class="font-semibold text-brand-primary hover:underline">Privacy Policy (RA 10173)</a>.
                    </span>
                </label>

                <button
                    type="submit"
                    class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-md bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                >
                    <span>Create Account</span>
                    <x-lucide-user-plus class="h-4 w-4" aria-hidden="true" />
                </button>
            </form>

            <div class="mt-6 flex items-center justify-between border-t border-border-subtle pt-4 text-xs text-text-secondary">
                <a href="{{ route('login') }}" class="font-semibold text-brand-primary hover:underline">Already have an account? Sign In</a>
                <a href="{{ route('landing') }}" class="hover:text-text-primary hover:underline">Home</a>
            </div>
        </div>
    </main>
</x-layouts.app>
