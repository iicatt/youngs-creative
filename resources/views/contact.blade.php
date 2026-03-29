@extends('layouts.app')

@section('title', 'Contact | Youngs Creative')

@section('content')
<main class="relative pt-32 pb-24 px-6 md:px-12 lg:px-24">
    <section class="mb-20">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-end justify-between gap-12">
            <div class="w-full md:w-2/3">
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-headline font-bold tracking-tight leading-[0.9] text-white uppercase">
                    LET'S BUILD THE <span class="text-primary-dim italic block">UNEXPECTED.</span>
                </h1>
            </div>
            <div class="w-full md:w-1/3 pb-4">
                <p class="text-on-surface-variant text-lg font-light leading-relaxed">
                    We don't do boring. We create digital experiences that disrupt, engage, and leave a mark. Tell us what's on your mind.
                </p>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-16">
        <div class="lg:col-span-8 bg-surface-container rounded-xl overflow-hidden">
            <div class="h-1 w-full bg-surface-variant">
                <div class="h-full bg-gradient-to-r from-primary to-secondary w-1/4"></div>
            </div>
            
            @if(session('success'))
                <div class="mb-8 p-6 rounded-xl bg-primary/20 border border-primary text-primary font-headline font-bold text-center flex items-center justify-center gap-3">
                    <span class="material-symbols-outlined text-2xl">check_circle</span>
                    {{ session('success') }}
                </div>
            @endif

            <form action="/contact" method="POST" class="p-8 md:p-12 space-y-12">
                @csrf
                
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <span class="text-secondary font-headline font-bold text-xl">01</span>
                        <h2 class="text-2xl font-headline font-bold">What do you need help with?</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="group relative cursor-pointer">
                            <input class="sr-only peer" name="service[]" type="checkbox" value="branding"/>
                            <div class="p-6 rounded-xl bg-surface-container-high border border-outline-variant/20 peer-checked:border-primary peer-checked:bg-primary/5 transition-all hover:bg-surface-container-highest">
                                <span class="material-symbols-outlined text-primary mb-4 block">brand_awareness</span>
                                <h3 class="font-headline font-bold text-lg mb-1">Branding & Identity</h3>
                                <p class="text-sm text-on-surface-variant">Defining your visual soul.</p>
                            </div>
                        </label>
                        <label class="group relative cursor-pointer">
                            <input class="sr-only peer" name="service[]" type="checkbox" value="web"/>
                            <div class="p-6 rounded-xl bg-surface-container-high border border-outline-variant/20 peer-checked:border-primary peer-checked:bg-primary/5 transition-all hover:bg-surface-container-highest">
                                <span class="material-symbols-outlined text-secondary mb-4 block">language</span>
                                <h3 class="font-headline font-bold text-lg mb-1">Digital Experience</h3>
                                <p class="text-sm text-on-surface-variant">High-conversion web design.</p>
                            </div>
                        </label>
                        <label class="group relative cursor-pointer">
                            <input class="sr-only peer" name="service[]" type="checkbox" value="content"/>
                            <div class="p-6 rounded-xl bg-surface-container-high border border-outline-variant/20 peer-checked:border-primary peer-checked:bg-primary/5 transition-all hover:bg-surface-container-highest">
                                <span class="material-symbols-outlined text-tertiary mb-4 block">movie</span>
                                <h3 class="font-headline font-bold text-lg mb-1">Motion & Content</h3>
                                <p class="text-sm text-on-surface-variant">Stories that move people.</p>
                            </div>
                        </label>
                        <label class="group relative cursor-pointer">
                            <input class="sr-only peer" name="service[]" type="checkbox" value="strategy"/>
                            <div class="p-6 rounded-xl bg-surface-container-high border border-outline-variant/20 peer-checked:border-primary peer-checked:bg-primary/5 transition-all hover:bg-surface-container-highest">
                                <span class="material-symbols-outlined text-white mb-4 block">insights</span>
                                <h3 class="font-headline font-bold text-lg mb-1">Creative Strategy</h3>
                                <p class="text-sm text-on-surface-variant">The roadmap to impact.</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <span class="text-secondary font-headline font-bold text-xl">02</span>
                        <h2 class="text-2xl font-headline font-bold">Tell us about the project</h2>
                    </div>
                    <div class="relative group">
                        <textarea name="description" class="w-full bg-surface-container-low border-b border-outline-variant/40 focus:border-primary focus:ring-0 transition-all py-4 px-0 text-white placeholder:text-neutral-600 resize-none" placeholder="Briefly describe your vision, goals, and any crazy ideas you have..." rows="4"></textarea>
                        <div class="absolute bottom-0 left-0 w-0 h-[2px] bg-gradient-to-r from-primary to-primary-dim transition-all duration-500 group-focus-within:w-full"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <span class="text-secondary font-headline font-bold text-xl">03</span>
                            <h2 class="text-2xl font-headline font-bold">Budget Range</h2>
                        </div>
                        <select name="budget" class="w-full bg-surface-container-low border-b border-outline-variant/40 focus:border-primary focus:ring-0 py-4 px-0 text-white appearance-none cursor-pointer">
                            <option disabled selected>Select an investment range</option>
                            <option value="5k-10k">Rp 5.000.000 — Rp 10.000.000</option>
                            <option value="10k-25k">Rp 10.000.000 — Rp 25.000.000</option>
                            <option value="25k-50k">Rp 25.000.000 — Rp 50.000.000</option>
                            <option value="50k+">Rp 50.000.000+</option>
                        </select>
                    </div>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <span class="text-secondary font-headline font-bold text-xl">04</span>
                            <h2 class="text-2xl font-headline font-bold">Timeline</h2>
                        </div>
                        <div class="flex flex-wrap gap-4">
                            <label class="cursor-pointer">
                                <input class="sr-only peer" name="timeline" type="radio" value="asap"/>
                                <span class="px-6 py-2 rounded-full border border-outline-variant/40 text-sm peer-checked:bg-primary peer-checked:text-on-primary transition-all block">ASAP</span>
                            </label>
                            <label class="cursor-pointer">
                                <input class="sr-only peer" name="timeline" type="radio" value="1-3-months"/>
                                <span class="px-6 py-2 rounded-full border border-outline-variant/40 text-sm peer-checked:bg-primary peer-checked:text-on-primary transition-all block">1-3 Months</span>
                            </label>
                            <label class="cursor-pointer">
                                <input class="sr-only peer" name="timeline" type="radio" value="flexible"/>
                                <span class="px-6 py-2 rounded-full border border-outline-variant/40 text-sm peer-checked:bg-primary peer-checked:text-on-primary transition-all block">Flexible</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <div class="flex items-center gap-4">
                        <span class="text-secondary font-headline font-bold text-xl">05</span>
                        <h2 class="text-2xl font-headline font-bold">The Basics</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="relative group">
                            <input name="name" class="w-full bg-transparent border-b border-outline-variant/40 focus:border-primary focus:ring-0 py-4 px-0 text-white placeholder:text-neutral-600" placeholder="Your Name" type="text" required/>
                            <div class="absolute bottom-0 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-focus-within:w-full"></div>
                        </div>
                        <div class="relative group">
                            <input name="email" class="w-full bg-transparent border-b border-outline-variant/40 focus:border-primary focus:ring-0 py-4 px-0 text-white placeholder:text-neutral-600" placeholder="Email Address" type="email" required/>
                            <div class="absolute bottom-0 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-focus-within:w-full"></div>
                        </div>
                        <div class="relative group">
                            <input name="website" class="w-full bg-transparent border-b border-outline-variant/40 focus:border-primary focus:ring-0 py-4 px-0 text-white placeholder:text-neutral-600" placeholder="Company Website (Optional)" type="text"/>
                            <div class="absolute bottom-0 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-focus-within:w-full"></div>
                        </div>
                        <div class="relative group">
                            <input name="source" class="w-full bg-transparent border-b border-outline-variant/40 focus:border-primary focus:ring-0 py-4 px-0 text-white placeholder:text-neutral-600" placeholder="Where did you hear about us?" type="text"/>
                            <div class="absolute bottom-0 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-focus-within:w-full"></div>
                        </div>
                    </div>
                </div>

                <div class="pt-8">
                    <button class="w-full py-6 rounded-xl bg-gradient-to-r from-primary to-primary-dim text-on-primary font-headline font-bold text-xl hover:scale-[1.02] active:scale-95 transition-all shadow-[0_20px_50px_rgba(186,158,255,0.2)]" type="submit">
                        SEND INQUIRY
                    </button>
                </div>
            </form>
        </div>

        <aside class="lg:col-span-4 space-y-12">
            <div class="bg-surface-container-high p-8 rounded-xl space-y-8">
                <div class="space-y-4">
                    <h4 class="font-headline font-bold text-primary uppercase tracking-widest text-sm">Direct Contact</h4>
                    <a class="text-2xl font-headline font-bold text-white hover:text-secondary transition-colors block break-all" href="mailto:{{ $settings->contact_email ?? 'hello@youngscreative.com' }}">
                        {{ $settings->contact_email ?? 'hello@youngscreative.com' }}
                    </a>
                </div>
                <div class="space-y-4">
                    <h4 class="font-headline font-bold text-primary uppercase tracking-widest text-sm">Our Studio</h4>
                    <p class="text-on-surface-variant leading-relaxed">
                        {!! nl2br(e($settings->studio_address ?? "Creative District\nTasikmalaya, West Java\nIndonesia")) !!}
                    </p>
                </div>
                <div class="space-y-4">
                    <h4 class="font-headline font-bold text-primary uppercase tracking-widest text-sm">Social Flow</h4>
                    <div class="flex flex-wrap gap-4">
                        <a class="w-12 h-12 rounded-full bg-surface-variant flex items-center justify-center hover:bg-secondary hover:text-on-secondary transition-all" href="#">
                            <span class="material-symbols-outlined">link</span>
                        </a>
                        <a class="w-12 h-12 rounded-full bg-surface-variant flex items-center justify-center hover:bg-secondary hover:text-on-secondary transition-all" href="https://wa.me/08996367802">
                            <span class="material-symbols-outlined">call</span>
                        </a>
                        <a class="w-12 h-12 rounded-full bg-surface-variant flex items-center justify-center hover:bg-secondary hover:text-on-secondary transition-all" href="#">
                            <span class="material-symbols-outlined">alternate_email</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="relative group overflow-hidden rounded-xl aspect-[4/5] bg-surface-container">
                <img class="w-full h-full object-cover opacity-60 group-hover:scale-110 transition-transform duration-700" data-alt="abstract digital artwork with flowing neon violet and lime ribbons against a deep black void with cinematic lighting and grain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtP25pIrG4HA_FoHYOGW_emfujJqaMQlBd5cj12cesohnYMQL4S4G63ErP-PmJPOZnCOp4Glii5rF59cGWngf4QQXZJrVJWCNeKsf5Seebmh_diD5QnNezwWfi87br49sMk_jlPrFSSCi7u1cK4hbWtV-3zC8lwTuTkD_voLqv9r-ZvJPe_nLGmdmMUHO_nVGrdggV_rM3kKYpa0bwpdQRyCEGkMhGB5N_OYkBP0t4dtKnjfGS3mM_Sgo4dVSgfs6waejLT4NDjTM"/>
                <div class="absolute inset-0 bg-gradient-to-t from-surface to-transparent"></div>
                <div class="absolute bottom-8 left-8 right-8">
                    <p class="font-headline font-bold text-xl text-white">We help brands find their digital frequency.</p>
                </div>
            </div>
        </aside>
    </div>
</main>
@endsection