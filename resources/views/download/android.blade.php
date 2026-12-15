<x-layouts.app title="Download iKarga Android App (APK) | Powered by USIntellix">
    <main id="main-content" class="flex min-h-screen items-center justify-center bg-[#EEF5FF] px-4 py-12 dark:bg-[#0B1220]">
        <div class="usx-chamfer w-full max-w-xl bg-white p-8 shadow-sm dark:bg-[#111C30]">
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
                        <span class="font-display text-lg font-extrabold tracking-tight text-[#040A47] dark:text-white">iKarga</span>
                        <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#0044E9] dark:text-sky-400">Powered by USIntellix</span>
                    </span>
                </a>
                <x-ui.theme-toggle />
            </div>

            <h1 class="mt-6 font-display text-2xl font-extrabold text-[#040A47] dark:text-white">
                Download iKarga for Android
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                Optimized <span class="font-numeric font-semibold">arm64-v8a</span> Android APK for Philippine drivers, PUV operators, and fleet teams.
            </p>

            <div class="mt-6 rounded-lg border border-[#0044E9]/25 bg-[#EEF5FF] p-4 text-sm text-[#040A47] dark:border-sky-400/25 dark:bg-white/5 dark:text-slate-200">
                <p class="font-semibold">Direct APK Package Pending Upload</p>
                <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                    The latest Android release package (<span class="font-numeric">iKarga-android.apk</span>) is being finalized. You can check the latest release build on GitHub or request early APK access from our team.
                </p>
            </div>

            <ol class="mt-6 space-y-3 text-xs text-slate-600 dark:text-slate-300">
                <li class="flex items-center gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-[#0044E9] font-numeric font-bold text-[#0044E9] dark:border-sky-400 dark:text-sky-400">01</span>
                    <span>Download <strong class="text-[#040A47] dark:text-white">iKarga-v1.0.0.apk</strong> onto your Android phone.</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-[#0044E9] font-numeric font-bold text-[#0044E9] dark:border-sky-400 dark:text-sky-400">02</span>
                    <span>Allow installation from your browser when prompted by Android.</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-[#0044E9] font-numeric font-bold text-[#0044E9] dark:border-sky-400 dark:text-sky-400">03</span>
                    <span>Sign in or create your free driver account to track verified fuel savings.</span>
                </li>
            </ol>

            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a
                    href="{{ $releasesUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-[#0044E9] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition-colors hover:bg-blue-700"
                >
                    <x-lucide-external-link class="h-4 w-4" aria-hidden="true" />
                    <span>View GitHub Releases</span>
                </a>
                <a
                    href="{{ route('landing') }}#request-demo"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-slate-300 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#040A47] transition-colors hover:border-[#0044E9] hover:text-[#0044E9] dark:border-white/25 dark:text-white"
                >
                    <span>Request Early APK</span>
                </a>
            </div>
        </div>
    </main>
</x-layouts.app>
