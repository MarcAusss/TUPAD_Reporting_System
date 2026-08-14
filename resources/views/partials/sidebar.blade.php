@php
    $user = auth()->user();

    $mainMenu = [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'permission' => 'dashboard.view',
        ],
        [
            'label' => 'ADL Management',
            'route' => null,
            'permission' => 'adls.view',
        ],
        [
            'label' => 'ADL Allocations',
            'route' => null,
            'permission' => 'allocations.view',
        ],
        [
            'label' => 'Projects',
            'route' => null,
            'permission' => 'projects.view',
        ],
        [
            'label' => 'Evaluation',
            'route' => null,
            'permission' => 'evaluations.view',
        ],
        [
            'label' => 'Approval',
            'route' => null,
            'permission' => 'approvals.view',
        ],
        [
            'label' => 'Implementation',
            'route' => null,
            'permission' => 'implementation.view',
        ],
        [
            'label' => 'Post-Documentation',
            'route' => null,
            'permission' => 'post-documents.view',
        ],
        [
            'label' => 'Payments',
            'route' => null,
            'permission' => 'disbursements.view',
        ],
        [
            'label' => 'Release of Assistance',
            'route' => null,
            'permission' => 'payouts.view',
        ],
        [
            'label' => 'Reports',
            'route' => null,
            'permission' => 'reports.view',
        ],
    ];

    $administrationMenu = [
        [
            'label' => 'User Management',
            'route' => null,
            'permission' => 'users.view',
        ],
        [
            'label' => 'Audit Logs',
            'route' => null,
            'permission' => 'audit.view',
        ],
        [
            'label' => 'Settings',
            'route' => null,
            'permission' => 'settings.view',
        ],
    ];

    $visibleMainMenu = array_filter(
        $mainMenu,
        fn ($item) => $user?->hasPermission(
            $item['permission']
        )
    );

    $visibleAdministrationMenu = array_filter(
        $administrationMenu,
        fn ($item) => $user?->hasPermission(
            $item['permission']
        )
    );
@endphp


{{-- <------------------------------------------- Desktop sidebar ------------------------------/> --}}

<aside
    class="fixed inset-y-0 left-0 z-40 hidden border-r border-slate-200 bg-white lg:block"
    :class="sidebarCollapsed ? 'w-[88px]' : 'w-[252px]'"
>
    <div class="flex h-full flex-col">

        {{-- <------------------------------------------- Brand ------------------------------/> --}}

        <div
            class="flex h-[74px] items-center border-b border-slate-100 px-5"
            :class="sidebarCollapsed ? 'justify-center' : 'justify-between'"
        >
            <div
                class="flex items-center gap-3 overflow-hidden"
                x-show="!sidebarCollapsed"
            >
                <div
                    class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-government-700 font-semibold text-white"
                >
                    T
                </div>

                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-900">
                        TUPAD
                    </p>

                    <p class="truncate text-[11px] text-slate-400">
                        Reporting System
                    </p>
                </div>
            </div>

            <button
                type="button"
                class="flex size-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900"
                @click="sidebarCollapsed = !sidebarCollapsed"
                aria-label="Toggle sidebar"
            >
                <svg
                    class="size-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <rect
                        x="3"
                        y="5"
                        width="18"
                        height="14"
                        rx="2"
                    />

                    <path d="M9 5v14" />
                </svg>
            </button>
        </div>


        {{-- <------------------------------------------- Navigation ------------------------------/> --}}

        <nav class="flex-1 overflow-y-auto px-4 py-6">

            @if (count($visibleMainMenu) > 0)
                <p
                    class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400"
                    x-show="!sidebarCollapsed"
                >
                    Menu
                </p>

                <div class="space-y-1">
                    @foreach ($visibleMainMenu as $item)
                        @php
                            $url = $item['route']
                                ? route($item['route'])
                                : '#';

                            $active = $item['route']
                                && request()->routeIs($item['route']);
                        @endphp

                        <a
                            href="{{ $url }}"
                            class="tupad-nav-item {{ $active ? 'tupad-nav-item-active' : '' }}"
                            :class="sidebarCollapsed ? 'justify-center px-0' : ''"
                        >
                            <svg
                                class="size-5 shrink-0"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <rect
                                    x="4"
                                    y="4"
                                    width="16"
                                    height="16"
                                    rx="2"
                                />

                                <path d="M8 9h8M8 13h8M8 17h5" />
                            </svg>

                            <span x-show="!sidebarCollapsed">
                                {{ $item['label'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif


            {{-- <------------------------------------------- Administration ------------------------------/> --}}

            @if (count($visibleAdministrationMenu) > 0)
                <p
                    class="mb-3 mt-8 px-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400"
                    x-show="!sidebarCollapsed"
                >
                    Administration
                </p>

                <div class="space-y-1">
                    @foreach ($visibleAdministrationMenu as $item)
                        <a
                            href="#"
                            class="tupad-nav-item"
                            :class="sidebarCollapsed ? 'justify-center px-0' : ''"
                        >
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
                                    r="3"
                                />

                                <path
                                    d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-2.12 2.12-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.03 1.56V20.3h-3v-.08a1.7 1.7 0 0 0-1.03-1.56 1.7 1.7 0 0 0-1.88.34l-.06.06-2.12-2.12.06-.06A1.7 1.7 0 0 0 7 15a1.7 1.7 0 0 0-1.56-1.03H5.3v-3h.14A1.7 1.7 0 0 0 7 9.94a1.7 1.7 0 0 0-.34-1.88L6.6 8l2.12-2.12.06.06A1.7 1.7 0 0 0 10.66 6a1.7 1.7 0 0 0 1.03-1.56V4.3h3v.14A1.7 1.7 0 0 0 15.72 6a1.7 1.7 0 0 0 1.88-.34l.06-.06 2.12 2.12-.06.06a1.7 1.7 0 0 0-.34 1.88 1.7 1.7 0 0 0 1.56 1.03h.14v3h-.14A1.7 1.7 0 0 0 19.4 15Z"
                                />
                            </svg>

                            <span x-show="!sidebarCollapsed">
                                {{ $item['label'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </nav>
    </div>
</aside>


{{-- <------------------------------------------- Mobile overlay ------------------------------/> --}}

<div
    x-cloak
    x-show="sidebarOpen"
    x-transition.opacity
    class="fixed inset-0 z-40 bg-slate-950/30 lg:hidden"
    @click="sidebarOpen = false"
></div>


{{-- <------------------------------------------- Mobile sidebar ------------------------------/> --}}

<aside
    x-cloak
    x-show="sidebarOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    class="fixed inset-y-0 left-0 z-50 w-[285px] border-r border-slate-200 bg-white lg:hidden"
>
    <div class="flex h-[74px] items-center justify-between border-b border-slate-100 px-5">
        <div class="flex items-center gap-3">
            <div class="flex size-10 items-center justify-center rounded-xl bg-government-700 font-semibold text-white">
                T
            </div>

            <div>
                <p class="text-sm font-semibold text-slate-900">
                    TUPAD
                </p>

                <p class="text-[11px] text-slate-400">
                    Reporting System
                </p>
            </div>
        </div>

        <button
            type="button"
            class="flex size-9 items-center justify-center rounded-lg hover:bg-slate-100"
            @click="sidebarOpen = false"
            aria-label="Close sidebar"
        >
            <svg
                class="size-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path d="M6 6l12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <nav class="overflow-y-auto p-4">
        <div class="space-y-1">
            @foreach ($visibleMainMenu as $item)
                @php
                    $url = $item['route']
                        ? route($item['route'])
                        : '#';

                    $active = $item['route']
                        && request()->routeIs($item['route']);
                @endphp

                <a
                    href="{{ $url }}"
                    class="tupad-nav-item {{ $active ? 'tupad-nav-item-active' : '' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        @if (count($visibleAdministrationMenu) > 0)
            <p class="mb-2 mt-7 px-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">
                Administration
            </p>

            <div class="space-y-1">
                @foreach ($visibleAdministrationMenu as $item)
                    <a
                        href="#"
                        class="tupad-nav-item"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </nav>
</aside>