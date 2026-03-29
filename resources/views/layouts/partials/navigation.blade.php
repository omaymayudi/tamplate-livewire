<div>
    <aside :class="[
            collapsed ? 'w-16' : 'w-64',
            mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
        ]"
        class="fixed top-0 left-0 h-full z-30 flex flex-col bg-base-100 border-r border-base-300 transition-all duration-300 ease-in-out overflow-hidden">

        {{-- Brand --}}
        <div class="flex items-center h-16 px-4 border-b border-base-300 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                    style="background: oklch(var(--p));">
                    <span class="font-black text-sm" style="color: oklch(var(--pc));">P</span>
                </div>
                <div x-show="!collapsed" x-transition:enter="transition-opacity duration-200 delay-100"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity duration-100" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0" class="min-w-0" x-cloak>
                    <p class="font-black text-base-content text-sm leading-none">Portfolio</p>
                    <p class="text-xs text-base-content/40 mt-0.5">Admin Panel</p>
                </div>
            </div>
        </div>



        {{-- Nav --}}
        <nav class="flex-1 py-3 overflow-y-auto overflow-x-hidden">

            <ul class="menu menu-sm gap-0.5 px-2">

                {{-- Dashboard --}}
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 rounded-xl py-2.5 font-medium relative group"
                        :class="collapsed ? 'justify-center px-3' : 'px-3'" style="color: oklch(var(--bc) / 0.6);">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span x-show="!collapsed" class="text-sm whitespace-nowrap" x-cloak>Dashboard</span>
                        <div x-show="collapsed"
                            class="absolute left-full ml-3 px-2.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50 shadow-lg"
                            style="background: oklch(var(--n)); color: oklch(var(--nc));" x-cloak>Dashboard</div>
                    </a>
                </li>



                {{-- ── Master Data (submenu) ────────────────────────────── --}}
                <li x-data="{ open: false }">

                    {{-- Trigger --}}
                    <a href="javascript:void(0)" @click="if (!collapsed) open = !open"
                        class="flex items-center gap-3 rounded-xl py-2.5 font-medium relative group" :class="[collapsed ? 'justify-center px-3' : 'justify-between px-3',
                            open && !collapsed ? 'bg-primary/10' : 'hover:bg-base-200'
                        ]" :style="open && !collapsed ? 'color: oklch(var(--p));' : 'color: oklch(var(--bc) / 0.6);'">

                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <ellipse cx="12" cy="5" rx="9" ry="3" stroke-width="2"></ellipse>
                                <path stroke-width="2" d="M3 5v6c0 1.7 4 3 9 3s9-1.3 9-3V5"></path>
                                <path stroke-width="2" d="M3 11v6c0 1.7 4 3 9 3s9-1.3 9-3v-6"></path>
                            </svg>
                            <span x-show="!collapsed" class="text-sm whitespace-nowrap" x-cloak>Master Data</span>
                        </div>

                        {{-- Chevron --}}
                        <svg x-show="!collapsed" class="w-3.5 h-3.5 shrink-0 transition-transform duration-200"
                            :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>

                        {{-- Tooltip saat collapsed --}}
                        <div x-show="collapsed"
                            class="absolute left-full ml-3 px-2.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50 shadow-lg"
                            style="background: oklch(var(--n)); color: oklch(var(--nc));" x-cloak>Master Data</div>
                    </a>

                    {{-- Submenu --}}
                    <ul x-show="open && !collapsed" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-1"
                        class="ml-4 pl-3 border-l-2 border-base-300 mt-1 space-y-0.5" x-cloak>

                        {{-- User Management --}}
                        <li>
                            <a href="{{ route('admin.users') }}"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-all hover:bg-base-200"
                                style="color: oklch(var(--bc) / 0.6);">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                User Management
                            </a>
                        </li>


                    </ul>
                </li>


            </ul>

            {{-- Divider --}}
            <div class="divider mx-3 my-1 text-xs before:bg-base-300 after:bg-base-300">
                <span x-show="!collapsed" class="text-base-content/30 text-xs" x-cloak>other</span>
            </div>

            {{-- Secondary --}}
            <ul class="menu menu-sm gap-0.5 px-2">

                {{-- View Portfolio --}}
                <li>
                    <a href="/" target="_blank"
                        class="flex items-center gap-3 rounded-xl py-2.5 font-medium hover:bg-base-200 relative group"
                        :class="collapsed ? 'justify-center px-3' : 'px-3'" style="color: oklch(var(--bc) / 0.5);">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        <span x-show="!collapsed" class="text-sm whitespace-nowrap" x-cloak>View Portfolio</span>
                        <div x-show="collapsed"
                            class="absolute left-full ml-3 px-2.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50 shadow-lg"
                            style="background: oklch(var(--n)); color: oklch(var(--nc));" x-cloak>View Portfolio</div>
                    </a>
                </li>

                {{-- Logout --}}
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 rounded-xl py-2.5 font-medium hover:bg-error/10 relative group"
                            :class="collapsed ? 'justify-center px-3' : 'px-3'" style="color: oklch(var(--er) / 0.7);">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span x-show="!collapsed" class="text-sm whitespace-nowrap" x-cloak>Logout</span>
                            <div x-show="collapsed"
                                class="absolute left-full ml-3 px-2.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity z-50 shadow-lg"
                                style="background: oklch(var(--n)); color: oklch(var(--nc));" x-cloak>Logout</div>
                        </button>
                    </form>
                </li>

            </ul>
        </nav>
        {{-- Collapse button --}}
        <div class="px-3 py-3 border-t border-base-300 shrink-0">
            <button @click="toggle()"
                class="w-full flex items-center gap-2 px-3 py-2 rounded-xl transition-all hover:bg-base-200"
                :class="collapsed ? 'justify-center' : ''" style="color: oklch(var(--bc) / 0.4);">
                <svg class="w-4 h-4 shrink-0 transition-transform duration-300" :class="collapsed ? 'rotate-180' : ''"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                </svg>
                <span x-show="!collapsed" class="text-xs whitespace-nowrap" x-cloak>
                    Collapse sidebar
                </span>
            </button>
        </div>

    </aside>
</div>