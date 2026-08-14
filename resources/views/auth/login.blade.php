<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        Sign In — {{ config('app.name') }}
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
    ])
</head>

<body class="min-h-screen bg-slate-50">
    <main class="grid min-h-screen lg:grid-cols-[minmax(420px,0.9fr)_minmax(520px,1.1fr)]">

        {{-- <------------------------------------------- Government identity panel ------------------------------/> --}}

        <section class="hidden bg-government-800 px-12 py-14 text-white lg:flex lg:flex-col">
            <div class="flex items-center gap-4">
                <div
                    class="flex size-12 items-center justify-center rounded-xl bg-white/10 text-lg font-semibold ring-1 ring-white/15"
                >
                    T
                </div>

                <div>
                    <p class="text-lg font-semibold">
                        TUPAD
                    </p>

                    <p class="text-sm text-white/60">
                        Reporting and Project Monitoring System
                    </p>
                </div>
            </div>

            <div class="my-auto max-w-xl">
                <p class="text-sm font-medium uppercase tracking-[0.15em] text-white/50">
                    Government Information System
                </p>

                <h1 class="mt-5 text-4xl font-semibold leading-tight tracking-[-0.035em]">
                    Secure program monitoring and reporting.
                </h1>

                <p class="mt-5 max-w-lg text-base leading-7 text-white/65">
                    Authorized personnel can manage TUPAD program records,
                    allocations, projects, beneficiaries, workflow, and
                    financial monitoring through a controlled system.
                </p>
            </div>

            <div class="border-t border-white/10 pt-6">
                <p class="text-xs leading-5 text-white/45">
                    Access to this system is restricted to authorized personnel.
                    System activities may be logged for security and audit purposes.
                </p>
            </div>
        </section>


        {{-- <------------------------------------------- Login panel ------------------------------/> --}}

        <section class="flex items-center justify-center px-5 py-10 sm:px-8 lg:px-14">
            <div class="w-full max-w-[430px]">
                <div class="mb-10 lg:hidden">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-11 items-center justify-center rounded-xl bg-government-700 font-semibold text-white"
                        >
                            T
                        </div>

                        <div>
                            <p class="font-semibold text-slate-900">
                                TUPAD
                            </p>

                            <p class="text-xs text-slate-400">
                                Reporting System
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-medium text-government-700">
                        Authorized Personnel
                    </p>

                    <h2 class="mt-2 text-3xl font-semibold tracking-[-0.03em] text-slate-900">
                        Sign in to your account
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Enter your assigned username and password to continue.
                    </p>
                </div>


                {{-- <------------------------------------------- Authentication errors ------------------------------/> --}}

                @if ($errors->any())
                    <div
                        class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3"
                        role="alert"
                    >
                        <div class="flex gap-3">
                            <svg
                                class="mt-0.5 size-5 shrink-0 text-red-600"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 8v5M12 16h.01" />
                            </svg>

                            <div>
                                <p class="text-sm font-medium text-red-800">
                                    Unable to sign in
                                </p>

                                <p class="mt-1 text-sm text-red-700">
                                    The username or password is incorrect, or the account is not active.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif


                {{-- <------------------------------------------- Login form ------------------------------/> --}}

                <form
                    method="POST"
                    action="{{ route('login') }}"
                    class="mt-8 space-y-5"
                >
                    @csrf

                    <div>
                        <label
                            for="username"
                            class="mb-2 block text-sm font-medium text-slate-700"
                        >
                            Username
                        </label>

                        <input
                            id="username"
                            name="username"
                            type="text"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="tupad-input"
                            placeholder="Enter username"
                        >
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label
                                for="password"
                                class="text-sm font-medium text-slate-700"
                            >
                                Password
                            </label>

                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-xs font-medium text-government-700 hover:text-government-900"
                                >
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <div
                            x-data="{ showPassword: false }"
                            class="relative"
                        >
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                class="tupad-input pr-12"
                                placeholder="Enter password"
                            >

                            <button
                                type="button"
                                class="absolute right-3 top-1/2 flex size-8 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-50 hover:text-slate-700"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            >
                                <svg
                                    class="size-5"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="2.5" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-3">
                        <input
                            type="checkbox"
                            name="remember"
                            class="size-4 rounded border-slate-300 text-government-700 focus:ring-government-200"
                        >

                        <span class="text-sm text-slate-600">
                            Keep me signed in on this device
                        </span>
                    </label>

                    <button
                        type="submit"
                        class="tupad-button-primary w-full"
                    >
                        Sign In
                    </button>
                </form>

                <div class="mt-8 border-t border-slate-200 pt-6">
                    <p class="text-center text-xs leading-5 text-slate-400">
                        For account access concerns, contact the authorized system administrator.
                    </p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>