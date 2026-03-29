<header x-data="{ open: false }" class="fixed top-0 w-full z-50 bg-neutral-900/40 backdrop-blur-xl border-b border-white/5 shadow-xl">
    <nav class="flex justify-between items-center px-8 py-6 max-w-[1920px] mx-auto relative">
        
        <a href="/" class="block hover:opacity-80 transition-opacity duration-300 z-50">
            <img src="{{ asset('images/logo-youngs.png') }}" alt="Youngs Creative Logo" class="h-8 md:h-10 w-auto object-contain">
        </a>

        <div class="hidden md:flex items-center gap-12">
            <a class="text-white/70 hover:text-white transition-all font-headline font-bold text-xs uppercase tracking-widest" href="/">Home</a>
            <a class="text-white/70 hover:text-white transition-all font-headline font-bold text-xs uppercase tracking-widest" href="/work">Work</a>
            <a class="text-white/70 hover:text-white transition-all font-headline font-bold text-xs uppercase tracking-widest" href="/contact">Contact</a>
            
            <a href="/contact" class="bg-gradient-to-r from-primary to-primary-dim px-8 py-3 rounded-full text-on-primary-container font-headline font-bold uppercase text-[10px] tracking-widest hover:scale-105 transition-transform">
                Start a Project
            </a>
        </div>

        <div class="flex md:hidden items-center z-50">
            <button @click="open = true" class="text-white focus:outline-none flex items-center p-2">
                <span class="material-symbols-outlined text-3xl">menu</span>
            </button>
        </div>
    </nav>

    <template x-teleport="body">
        <div x-show="open" class="md:hidden" style="display: none;">
            
            <div x-show="open" 
                 x-transition.opacity.duration.300ms
                 @click="open = false"
                 class="fixed inset-0 backdrop-blur-sm"
                 style="background-color: rgba(0,0,0,0.8) !important; z-index: 9998 !important;">
                 </div>

            <div x-show="open" 
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="fixed top-0 left-0 w-[280px] h-full shadow-2xl flex flex-col border-r border-white/10"
                 style="background-color: #050505 !important; z-index: 9999 !important;"> 
                 <div class="flex items-center justify-between p-6 border-b border-white/10">
                    <img src="{{ asset('images/logo-youngs.png') }}" alt="Youngs Creative Logo" class="h-8 md:h-10 w-auto object-contain">
                    <button @click="open = false" class="text-white hover:text-primary transition-colors p-1">
                        <span class="material-symbols-outlined text-3xl">close</span>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto py-6 px-4 flex flex-col gap-2">
                    <a href="/" class="flex items-center gap-4 px-4 py-3 bg-white text-black rounded-xl font-headline font-bold transition-all">
                        <span class="material-symbols-outlined text-[22px]">home</span> Home
                    </a>
                    <a href="/work" class="flex items-center gap-4 px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white rounded-xl font-headline font-bold transition-all">
                        <span class="material-symbols-outlined text-[22px]">folder_open</span> Work
                    </a>
                    <a href="#services" class="flex items-center gap-4 px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white rounded-xl font-headline font-bold transition-all">
                        <span class="material-symbols-outlined text-[22px]">design_services</span> Services
                    </a>
                    <a href="/contact" class="flex items-center gap-4 px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white rounded-xl font-headline font-bold transition-all">
                        <span class="material-symbols-outlined text-[22px]">mail</span> Contact
                    </a>
                </div>

                <div class="p-4 border-t border-white/10">
                    <a href="/contact" class="flex items-center gap-4 px-4 py-3 text-primary hover:text-white transition-colors font-headline font-bold rounded-xl hover:bg-white/5">
                        <span class="material-symbols-outlined text-[22px]">rocket_launch</span>
                        Start Project
                    </a>
                </div>

            </div>
        </div>
    </template>
</header>