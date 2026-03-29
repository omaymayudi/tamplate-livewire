<div class="min-h-screen flex">

    {{-- ═══════════════════════════════════════════════════════════
         KIRI — BRANDING
    ═══════════════════════════════════════════════════════════ --}}
    <div
        class="hidden lg:flex w-1/2 bg-primary flex-col items-center justify-center relative overflow-hidden px-16 bg-primary">

        {{-- Background decoration --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-32 -right-32 w-96 h-96 bg-white/5 rounded-full"></div>
            <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-white/5 rounded-full"></div>
            <div class="absolute top-1/2 left-1/4 w-40 h-40 bg-white/5 rounded-full -translate-y-1/2"></div>
            <div class="absolute inset-0 opacity-5"
                style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 40px 40px;">
            </div>
        </div>

        {{-- Content --}}
        <div class="relative text-center z-10">

            {{-- Logo --}}
            <div
                class="w-24 h-24 bg-white/20 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-2xl backdrop-blur-sm border border-white/20">
                <span class="text-white font-black text-5xl">P</span>
            </div>

            <h2 class="text-4xl font-black mb-3 text-white">My Portfolio</h2>
            <p class="text-white/70 text-lg mb-2">Full Stack Laravel Developer</p>
            <p class="text-white/50 text-sm max-w-xs mx-auto leading-relaxed">
                Building modern, scalable web applications with passion and precision.
            </p>

            {{-- Stats --}}
            <div class="flex items-center justify-center gap-10 mt-12">
                <div class="text-center">
                    <p class="text-3xl font-black text-white">5+</p>
                    <p class="text-white/50 text-xs uppercase tracking-widest mt-0.5">Years</p>
                </div>
                <div class="w-px h-10 bg-white/20"></div>
                <div class="text-center">
                    <p class="text-3xl font-black text-white">50+</p>
                    <p class="text-white/50 text-xs uppercase tracking-widest mt-0.5">Projects</p>
                </div>
                <div class="w-px h-10 bg-white/20"></div>
                <div class="text-center">
                    <p class="text-3xl font-black text-white">20+</p>
                    <p class="text-white/50 text-xs uppercase tracking-widest mt-0.5">Clients</p>
                </div>
            </div>

            {{-- Tech badges --}}
            <div class="flex flex-wrap justify-center gap-2 mt-10">
                @foreach (['Laravel', 'Livewire', 'Vue.js', 'TailwindCSS', 'MySQL', 'Docker'] as $tech)
                    <span
                        class="px-3 py-1 bg-white/10 rounded-full text-white/80 text-xs font-medium border border-white/10">
                        {{ $tech }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         KANAN — FORM LOGIN
    ═══════════════════════════════════════════════════════════ --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-between bg-base-100 px-8 py-8 md:px-14 bg-base-200">

        {{-- Logo mobile only --}}
        <div class="flex items-center gap-2 lg:hidden">
            <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                <span class="text-primary-content font-black text-sm">P</span>
            </div>
            <span class="font-black text-base-content">Portfolio</span>
        </div>

        {{-- Form area --}}
        <div class="w-full max-w-md mx-auto py-12">

            {{-- Heading --}}
            <div class="mb-10">
                <h1 class="text-3xl font-black text-base-content mb-2">Welcome back 👋</h1>
                <p class="text-base-content/50 text-sm">Sign in to manage your portfolio</p>
            </div>

            {{-- Fields --}}
            <div class="space-y-5">

                {{-- Login --}}
                <div>
                    <label class="block text-sm font-semibold text-base-content/70 mb-1.5">
                        Email or Username
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-base-content/30 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        <input wire:model="login" type="text" placeholder="mayudi or mayudi@email.com" autofocus
                            wire:keydown.enter="authenticate"
                            class="input input-bordered w-full pl-10 @error('login') input-error @enderror" />
                    </div>
                    @error('login')
                        <p class="text-error text-xs mt-1.5 flex items-center gap-1">
                            <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div x-data="{ show: false }">
                    <label class="block text-sm font-semibold text-base-content/70 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-base-content/30 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <input wire:model="password" :type="show ? 'text' : 'password'" placeholder="••••••••"
                            wire:keydown.enter="authenticate"
                            class="input input-bordered w-full pl-10 pr-12 @error('password') input-error @enderror" />
                        <button type="button" @click="show = !show"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-base-content/30 hover:text-base-content transition">
                            <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                x-cloak>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 4.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-error text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember me --}}
                <div class="flex items-center gap-2">
                    <input wire:model="remember" type="checkbox" id="remember"
                        class="checkbox checkbox-primary checkbox-sm" />
                    <label for="remember" class="text-sm text-base-content/60 cursor-pointer select-none">
                        Keep me signed in
                    </label>
                </div>

                {{-- Submit --}}
                <button wire:click="authenticate" wire:loading.attr="disabled"
                    class="btn btn-primary w-full text-base font-semibold mt-2">
                    <span wire:loading wire:target="authenticate" class="loading loading-spinner loading-sm"></span>
                    <svg wire:loading.remove wire:target="authenticate" class="w-4 h-4" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    <span wire:loading.remove wire:target="authenticate">Sign In</span>
                    <span wire:loading wire:target="authenticate">Signing in...</span>
                </button>

            </div>

            {{-- Back to portfolio --}}
            <div class="mt-8 text-center">
                <a href="/"
                    class="text-sm text-base-content/40 hover:text-primary transition inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Portfolio
                </a>
            </div>
        </div>

        {{-- Footer --}}
        <p class="text-xs text-base-content/30 text-center">
            © {{ now()->year }} Portfolio Admin Panel
        </p>
    </div>

</div>
