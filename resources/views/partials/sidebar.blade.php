@php
    /* <------------------------------------------- Authenticated user ------------------------------/> */

    $user = auth()->user();


    /* <------------------------------------------- Main navigation ------------------------------/> */

    $mainMenu = [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'permission' => 'dashboard.view',
            'icon' => 'dashboard',
        ],
    ]; 


    /* <------------------------------------------- Administration navigation ------------------------------/> */

    $administrationMenu = [
        [
            'label' => 'User Management',
            'route' => 'admin.users.index',
            'permission' => 'users.view',
            'icon' => 'users',
        ],
        [
            'label' => 'Office Management',    
            'route' => 'admin.offices.index',
            'permission' => 'offices.view',
            'icon' => 'office',
        ],
        [   
            'label' => 'Geographic Management',
            'route' => 'admin.geography.index',
            'permission' => 'geography.view',
            'icon' => 'geography',
        ],
    ];


    /* <------------------------------------------- Filter visible main navigation ------------------------------/> */

    $visibleMainMenu = collect($mainMenu)
        ->filter(
            fn (array $item) =>
                $user?->hasPermission($item['permission'])
        )
        ->values();


    /* <------------------------------------------- Filter visible administration navigation ------------------------------/> */

    $visibleAdministrationMenu = collect($administrationMenu)
        ->filter(
            fn (array $item) =>
                $user?->hasPermission($item['permission'])
        )
        ->values();


    /* <------------------------------------------- Route active helper ------------------------------/> */

    $isRouteActive = function (string $route): bool {
        if ($route === 'dashboard') {
            return request()->routeIs('dashboard');
        }

        return request()->routeIs(
            str_replace(
                '.index',
                '.*',
                $route
            )
        );
    };
@endphp


{{-- <------------------------------------------- Desktop sidebar ------------------------------/> --}}

<aside
    class="fixed inset-y-0 left-0 z-40 hidden border-r border-slate-200 bg-white transition-all duration-300 lg:flex lg:flex-col"
    :class="sidebarCollapsed ? 'w-[84px]' : 'w-[260px]'"
>
    {{-- <------------------------------------------- Desktop sidebar header ------------------------------/> --}}

    <div
        class="flex h-[72px] shrink-0 items-center border-b border-slate-100 px-5"
        :class="sidebarCollapsed ? 'justify-center px-3' : 'justify-between'"
    >
        <a
            href="{{ route('dashboard') }}"
            class="flex min-w-0 items-center gap-3"
        >
            {{-- <------------------------------------------- System mark ------------------------------/> --}}

            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-government-700 text-sm font-bold text-white">
                T
            </div>


            {{-- <------------------------------------------- System title ------------------------------/> --}}

            <div
                class="min-w-0"
                x-show="!sidebarCollapsed"
                x-cloak
            >
                <p class="truncate text-sm font-semibold tracking-[-0.01em] text-slate-900">
                    TUPAD Reporting
                </p>

                <p class="mt-0.5 truncate text-[11px] text-slate-400">
                    Project Monitoring System
                </p>
            </div>
        </a>


        {{-- <------------------------------------------- Collapse desktop sidebar button ------------------------------/> --}}

        <button
            type="button"
            x-show="!sidebarCollapsed"
            x-cloak
            x-on:click="sidebarCollapsed = true"
            class="flex size-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-50 hover:text-slate-700"
            aria-label="Collapse sidebar"
        >
            <svg
                class="size-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M15 18l-6-6 6-6"
                />
            </svg>
        </button>


        {{-- <------------------------------------------- Expand desktop sidebar button ------------------------------/> --}}

        <button
            type="button"
            x-show="sidebarCollapsed"
            x-cloak
            x-on:click="sidebarCollapsed = false"
            class="absolute -right-3 top-[84px] flex size-7 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-400 shadow-sm transition hover:text-slate-700"
            aria-label="Expand sidebar"
        >
            <svg
                class="size-3.5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M9 18l6-6-6-6"
                />
            </svg>
        </button>
    </div>


    {{-- <------------------------------------------- Desktop sidebar navigation ------------------------------/> --}}

    <nav class="flex-1 overflow-y-auto px-3 py-5">

        {{-- <------------------------------------------- Main menu label ------------------------------/> --}}

        @if ($visibleMainMenu->isNotEmpty())
            <p
                class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400"
                x-show="!sidebarCollapsed"
                x-cloak
            >
                Menu
            </p>


            {{-- <------------------------------------------- Main navigation items ------------------------------/> --}}

            <div class="space-y-1">
                @foreach ($visibleMainMenu as $item)
                    @php
                        $active = $isRouteActive(
                            $item['route']
                        );
                    @endphp

                    <a
                        href="{{ route($item['route']) }}"
                        class="tupad-nav-item {{ $active ? 'tupad-nav-item-active' : '' }}"
                        :class="sidebarCollapsed ? 'justify-center px-0' : ''"
                        title="{{ $item['label'] }}"
                    >
                        {{-- <------------------------------------------- Dashboard icon ------------------------------/> --}}

                        @if ($item['icon'] === 'dashboard')
                            <svg
                                class="size-5 shrink-0"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <rect
                                    x="3"
                                    y="3"
                                    width="7"
                                    height="7"
                                    rx="1.5"
                                />

                                <rect
                                    x="14"
                                    y="3"
                                    width="7"
                                    height="7"
                                    rx="1.5"
                                />

                                <rect
                                    x="3"
                                    y="14"
                                    width="7"
                                    height="7"
                                    rx="1.5"
                                />

                                <rect
                                    x="14"
                                    y="14"
                                    width="7"
                                    height="7"
                                    rx="1.5"
                                />
                            </svg>
                        @endif


                        {{-- <------------------------------------------- Main item label ------------------------------/> --}}

                        <span
                            x-show="!sidebarCollapsed"
                            x-cloak
                            class="truncate"
                        >
                            {{ $item['label'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        @endif


        {{-- <------------------------------------------- Administration menu ------------------------------/> --}}

        @if ($visibleAdministrationMenu->isNotEmpty())
            <div class="mt-8">
                <p
                    class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400"
                    x-show="!sidebarCollapsed"
                    x-cloak
                >
                    Administration
                </p>


                {{-- <------------------------------------------- Administration navigation items ------------------------------/> --}}

                <div class="space-y-1">
                    @foreach ($visibleAdministrationMenu as $item)
                        @php
                            $active = $isRouteActive(
                                $item['route']
                            );
                        @endphp

                        <a
                            href="{{ route($item['route']) }}"
                            class="tupad-nav-item {{ $active ? 'tupad-nav-item-active' : '' }}"
                            :class="sidebarCollapsed ? 'justify-center px-0' : ''"
                            title="{{ $item['label'] }}"
                        >
                            {{-- <------------------------------------------- User Management icon ------------------------------/> --}}

                            @if ($item['icon'] === 'users')
                                <svg
                                    class="size-5 shrink-0"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"
                                    />

                                    <circle
                                        cx="9"
                                        cy="7"
                                        r="4"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M22 21v-2a4 4 0 00-3-3.87"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 3.13a4 4 0 010 7.75"
                                    />
                                </svg>
                            @endif


                            {{-- <------------------------------------------- Office Management icon ------------------------------/> --}}

                            @if ($item['icon'] === 'office')
                                <svg
                                    class="size-5 shrink-0"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M4 21V5a2 2 0 012-2h8a2 2 0 012 2v16"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 9h2a2 2 0 012 2v10"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8 7h4M8 11h4M8 15h4"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M2 21h20"
                                    />
                                </svg>
                            @endif


                            {{-- <------------------------------------------- Geographic Management icon ------------------------------/> --}}

                            @if ($item['icon'] === 'geography')
                                <svg
                                    class="size-5 shrink-0"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="9"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 12h18"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 3a15 15 0 010 18"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 3a15 15 0 000 18"
                                    />
                                </svg>
                            @endif


                            {{-- <------------------------------------------- Administration item label ------------------------------/> --}}

                            <span
                                x-show="!sidebarCollapsed"
                                x-cloak
                                class="truncate"
                            >
                                {{ $item['label'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </nav>


    {{-- <------------------------------------------- Desktop sidebar footer ------------------------------/> --}}

    <div class="shrink-0 border-t border-slate-100 p-3">
        <div
            class="flex items-center gap-3 rounded-xl px-3 py-3"
            :class="sidebarCollapsed ? 'justify-center px-0' : ''"
        >
            {{-- <------------------------------------------- User avatar ------------------------------/> --}}

            <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-government-100 text-xs font-semibold uppercase text-government-800">
                {{ mb_substr(
                    $user?->first_name
                        ?: $user?->username
                        ?: 'U',
                    0,
                    1
                ) }}
            </div>


            {{-- <------------------------------------------- User identity ------------------------------/> --}}

            <div
                class="min-w-0 flex-1"
                x-show="!sidebarCollapsed"
                x-cloak
            >
                <p class="truncate text-sm font-medium text-slate-800">
                    {{ $user?->full_name ?: $user?->username }}
                </p>

                <p class="mt-0.5 truncate text-xs text-slate-400">
                    {{ $user?->role?->name ?? 'User' }}
                </p>
            </div>
        </div>
    </div>
</aside>


{{-- <------------------------------------------- Mobile sidebar backdrop ------------------------------/> --}}

<div
    x-show="mobileSidebarOpen"
    x-cloak
    x-transition.opacity
    x-on:click="mobileSidebarOpen = false"
    class="fixed inset-0 z-40 bg-slate-950/30 backdrop-blur-[1px] lg:hidden"
></div>


{{-- <------------------------------------------- Mobile sidebar ------------------------------/> --}}

<aside
    x-show="mobileSidebarOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    class="fixed inset-y-0 left-0 z-50 flex w-[280px] flex-col border-r border-slate-200 bg-white shadow-xl lg:hidden"
>
    {{-- <------------------------------------------- Mobile sidebar header ------------------------------/> --}}

    <div class="flex h-[72px] shrink-0 items-center justify-between border-b border-slate-100 px-5">
        <a
            href="{{ route('dashboard') }}"
            class="flex min-w-0 items-center gap-3"
            x-on:click="mobileSidebarOpen = false"
        >
            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-government-700 text-sm font-bold text-white">
                T
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-slate-900">
                    TUPAD Reporting
                </p>

                <p class="mt-0.5 truncate text-[11px] text-slate-400">
                    Project Monitoring System
                </p>
            </div>
        </a>


        {{-- <------------------------------------------- Close mobile sidebar ------------------------------/> --}}

        <button
            type="button"
            x-on:click="mobileSidebarOpen = false"
            class="flex size-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-50 hover:text-slate-700"
            aria-label="Close sidebar"
        >
            <svg
                class="size-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6 18L18 6M6 6l12 12"
                />
            </svg>
        </button>
    </div>


    {{-- <------------------------------------------- Mobile navigation ------------------------------/> --}}

    <nav class="flex-1 overflow-y-auto px-3 py-5">

        {{-- <------------------------------------------- Mobile main menu ------------------------------/> --}}

        @if ($visibleMainMenu->isNotEmpty())
            <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">
                Menu
            </p>

            <div class="space-y-1">
                @foreach ($visibleMainMenu as $item)
                    @php
                        $active = $isRouteActive(
                            $item['route']
                        );
                    @endphp

                    <a
                        href="{{ route($item['route']) }}"
                        x-on:click="mobileSidebarOpen = false"
                        class="tupad-nav-item {{ $active ? 'tupad-nav-item-active' : '' }}"
                    >
                        @if ($item['icon'] === 'dashboard')
                            <svg
                                class="size-5 shrink-0"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <rect
                                    x="3"
                                    y="3"
                                    width="7"
                                    height="7"
                                    rx="1.5"
                                />

                                <rect
                                    x="14"
                                    y="3"
                                    width="7"
                                    height="7"
                                    rx="1.5"
                                />

                                <rect
                                    x="3"
                                    y="14"
                                    width="7"
                                    height="7"
                                    rx="1.5"
                                />

                                <rect
                                    x="14"
                                    y="14"
                                    width="7"
                                    height="7"
                                    rx="1.5"
                                />
                            </svg>
                        @endif

                        <span>
                            {{ $item['label'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        @endif


        {{-- <------------------------------------------- Mobile administration menu ------------------------------/> --}}

        @if ($visibleAdministrationMenu->isNotEmpty())
            <div class="mt-8">
                <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">
                    Administration
                </p>

                <div class="space-y-1">
                    @foreach ($visibleAdministrationMenu as $item)
                        @php
                            $active = $isRouteActive(
                                $item['route']
                            );
                        @endphp

                        <a
                            href="{{ route($item['route']) }}"
                            x-on:click="mobileSidebarOpen = false"
                            class="tupad-nav-item {{ $active ? 'tupad-nav-item-active' : '' }}"
                        >
                            @if ($item['icon'] === 'users')
                                <svg
                                    class="size-5 shrink-0"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"
                                    />

                                    <circle
                                        cx="9"
                                        cy="7"
                                        r="4"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M22 21v-2a4 4 0 00-3-3.87"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 3.13a4 4 0 010 7.75"
                                    />
                                </svg>
                            @endif

                            @if ($item['icon'] === 'office')
                                <svg
                                    class="size-5 shrink-0"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M4 21V5a2 2 0 012-2h8a2 2 0 012 2v16"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 9h2a2 2 0 012 2v10"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8 7h4M8 11h4M8 15h4"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M2 21h20"
                                    />
                                </svg>
                            @endif

                            @if ($item['icon'] === 'geography')
                                <svg
                                    class="size-5 shrink-0"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="9"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 12h18"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 3a15 15 0 010 18"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 3a15 15 0 000 18"
                                    />
                                </svg>
                            @endif

                            <span>
                                {{ $item['label'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </nav>


    {{-- <------------------------------------------- Mobile sidebar user footer ------------------------------/> --}}

    <div class="shrink-0 border-t border-slate-100 p-4">
        <div class="flex items-center gap-3">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-government-100 text-xs font-semibold uppercase text-government-800">
                {{ mb_substr(
                    $user?->first_name
                        ?: $user?->username
                        ?: 'U',
                    0,
                    1
                ) }}
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-medium text-slate-800">
                    {{ $user?->full_name ?: $user?->username }}
                </p>

                <p class="mt-0.5 truncate text-xs text-slate-400">
                    {{ $user?->role?->name ?? 'User' }}
                </p>
            </div>
        </div>
    </div>
</aside>