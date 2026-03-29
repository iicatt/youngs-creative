<footer class="w-full bg-[#0e0e0e] pt-24 pb-12 overflow-hidden border-t border-white/5">
    <div class="max-w-[1400px] mx-auto px-6 md:px-12">
        
        <div class="flex flex-col lg:flex-row justify-between items-end gap-12 mb-24">
            <div class="max-w-4xl">
                <h2 class="text-5xl md:text-7xl lg:text-8xl font-bold text-white leading-[0.9] tracking-tighter uppercase">
                    Let's Build <br/> 
                    <span class="text-secondary italic">The Unexpected.</span>
                </h2>
            </div>
            
            <div class="w-full lg:w-auto">
                <div class="p-6 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md">
                    <p class="text-neutral-500 text-[10px] uppercase tracking-[0.3em] mb-3">Studio Location</p>
                    <p class="text-white text-sm leading-relaxed uppercase tracking-widest">
                        {!! nl2br(e($settings->studio_address ?? "Tasikmalaya, West Java\nIndonesia")) !!}
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12 py-12 border-y border-white/5">
            <div class="space-y-4">
                <img src="{{ asset('images/logo-youngs.png') }}" alt="Youngs Creative Logo" class="h-8 md:h-10 w-auto object-contain">
                <p class="text-neutral-500 text-xs uppercase tracking-widest leading-relaxed">
                    Transcending the limits of the digital canvas.
                </p>
            </div>

            <div class="space-y-4">
                <h4 class="text-secondary text-[10px] uppercase tracking-[0.4em] font-bold">Socials</h4>
                <div class="flex flex-col gap-2">
                    <a href="{{ $settings->instagram_url ?? '#' }}" class="text-white hover:text-primary transition-colors text-xs uppercase tracking-[0.2em]">Instagram</a>
                    <a href="{{ $settings->linkedin_url ?? '#' }}" class="text-white hover:text-primary transition-colors text-xs uppercase tracking-[0.2em]">LinkedIn</a>
                    <a href="{{ $settings->behance_url ?? '#' }}" class="text-white hover:text-primary transition-colors text-xs uppercase tracking-[0.2em]">Behance</a>
                    <a href="https://wa.me/08996367802" class="text-white hover:text-primary transition-colors text-xs uppercase tracking-[0.2em]">WhatsApp</a>
                </div>
            </div>

            <div class="space-y-4">
                <h4 class="text-secondary text-[10px] uppercase tracking-[0.4em] font-bold">Inquiries</h4>
                <a href="mailto:{{ $settings->contact_email ?? 'hello@youngscreative.com' }}" class="text-white hover:text-secondary transition-colors text-xs uppercase tracking-[0.2em] block break-all">
                    {{ $settings->contact_email ?? 'hello@youngscreative.com' }}
                </a>
            </div>

            <div class="flex justify-start lg:justify-end items-center">
                <a href="/contact" class="group flex items-center gap-4 text-white uppercase text-xs tracking-[0.3em] hover:text-primary transition-all">
                    Start a Project
                    <div class="w-12 h-12 rounded-full border border-white/20 flex items-center justify-center group-hover:bg-white group-hover:text-black transition-all">
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </div>
                </a>
            </div>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center pt-8 gap-4">
            <p class="text-neutral-600 text-[10px] uppercase tracking-[0.3em]">
                © 2026 Youngs Creative Group.
            </p>
            <div class="flex gap-6">
                <a href="#" class="text-neutral-600 hover:text-white text-[10px] uppercase tracking-[0.3em] transition-colors">Privacy</a>
                <a href="#" class="text-neutral-600 hover:text-white text-[10px] uppercase tracking-[0.3em] transition-colors">Terms</a>
            </div>
        </div>
    </div>
</footer>