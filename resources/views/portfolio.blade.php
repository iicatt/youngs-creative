@extends('layouts.app')

@section('title', 'Work | Youngs Creative')

@section('content')
<main class="relative pt-32">
    <section class="px-8 mb-20">
        <div class="max-w-[1920px] mx-auto relative z-10">
            <h1 class="text-[clamp(3rem,8vw,6rem)] font-headline font-black leading-[0.85] tracking-tighter uppercase mb-6">
                SELECTED <span class="text-primary italic">WORKS.</span>
            </h1>
            <p class="text-on-surface-variant text-lg font-light leading-relaxed max-w-2xl border-l-2 border-primary-dim pl-6">
                A curated exhibition of our multi-disciplinary projects. From cinematic storytelling and bold brand identities to high-performance web systems.
            </p>
        </div>
    </section>

    <section class="px-8 pb-32">
        <div class="max-w-[1920px] mx-auto">
            <div class="flex flex-wrap items-center gap-4 mb-16 sticky top-28 z-40">
                <div class="glass-panel p-2 rounded-full border border-white/5 flex flex-wrap gap-2">
                    <button class="px-6 py-2 rounded-full bg-secondary text-on-secondary font-label font-bold text-xs uppercase tracking-widest transition-all">All</button>
                    <button class="px-6 py-2 rounded-full hover:bg-white/10 text-on-surface-variant hover:text-white font-label font-bold text-xs uppercase tracking-widest transition-all">Photography & Videography</button>
                    <button class="px-6 py-2 rounded-full hover:bg-white/10 text-on-surface-variant hover:text-white font-label font-bold text-xs uppercase tracking-widest transition-all">Graphic Design & Branding</button>
                    <button class="px-6 py-2 rounded-full hover:bg-white/10 text-on-surface-variant hover:text-white font-label font-bold text-xs uppercase tracking-widest transition-all">Web Development</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8">
                
                <div class="md:col-span-8 group relative overflow-hidden rounded-xl aspect-[16/9] bg-surface-container">
                    <img class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700 ease-out" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCsmzScyT8gn2qe0rarbsl0X2IX6qNvzT25LziX6E9DXP9bpb-miNidXxVdyh_ZEd8s61Lsi_DHsnGmaItJAfEOVFOrWeuOfrncvHjjeNaqkCvRGoIo8FHXx9O_0v1oCVYfwE1-H_a1OqPlYB1wpTDQYpaLyzlBJk--dgyjbtNTds3N6GV-7ODCTIPykrl3mIGa4pwOekZMb_Y0dL2HiBILJ4b88k5x6oLFnUcQvlN-AHUBbX8QDn02xkEw8JJzHnflXaDzMqRGYdI" alt="E-Voting System"/>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 p-12 flex flex-col justify-end">
                        <span class="font-label text-secondary text-xs font-bold tracking-[0.2em] mb-2 uppercase">Web Development • RFID Integration</span>
                        <h3 class="font-headline text-4xl font-bold uppercase tracking-tight text-white mb-4">Student President E-Voting System</h3>
                        <div class="flex items-center gap-4">
                            <span class="w-12 h-[2px] bg-primary"></span>
                            <span class="font-label text-sm text-white/70 hover:text-white transition-colors cursor-pointer">View Technical Specs</span>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-4 group relative overflow-hidden rounded-xl aspect-[4/5] bg-surface-container mt-12 md:mt-24">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-all duration-1000" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKkbokP72xJC6PDQVDnC28E5M3dCGRTSDfcedjkz2ImYfdsmeHwxZxWwG73p2LiJK4AekoSUDtms1mCWlsITvoLak1Qusrt6Mqufe2LabuHqIyr5iRy3iP--RsRSLNxLMDhK4bp9KQOUU1W5Db6KvqZhiBAANYVAYI5M8H9TUQ5cxUxPuVqK_tOiyyexjdOg5eS-f4l-1-l5R5WjK-04HwvIerjVuCTmwXze15IrkEW1UVzTSrhtWUyMWSP0I_ZWc4LhaogjuYpzM" alt="Barokah Putri Identity"/>
                    <div class="absolute inset-0 glass-panel opacity-0 group-hover:opacity-100 transition-all duration-500 p-8 flex flex-col justify-center items-center text-center">
                        <h3 class="font-headline text-2xl font-bold uppercase mb-2">Barokah Putri</h3>
                        <p class="font-label text-xs tracking-widest text-secondary font-bold uppercase mb-4">Brand Identity</p>
                        <span class="px-4 py-2 border border-white/20 rounded-full text-xs font-bold uppercase">See Details</span>
                    </div>
                </div>

                <div class="md:col-span-5 group relative overflow-hidden rounded-xl aspect-square bg-surface-container">
                    <img class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCxmx1wDQpPeYyCe3y5uCbseA0aAlIDf28YjxTmYvGaLTIDSL0l6rwjJrrCTTFMRqowx0UnCdDX-XiOD-03VwjC0dQ1Dr9Z8DL6mAn0tw56BBODp1fhilXmj4MvhtuIbP4SBmjcxil7diyyu-6iM48I24K18HhzA9IuPn1L_Rr3f6NWKSYO0lDK8sx-Nj2Ue-psC0fu9epxH-WnGkK9R2AnZHJ0qXjFGKhl3bMUJWPyfchwflMCzobFJ-ZAnY2TQOvJabAsDp4SuA0" alt="MinIO Implementation"/>
                    <div class="absolute inset-0 bg-primary/10 mix-blend-overlay opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="absolute bottom-0 left-0 p-8 transform translate-y-full group-hover:translate-y-0 transition-transform duration-500 w-full bg-gradient-to-t from-black to-transparent">
                        <h3 class="font-headline text-2xl font-bold text-white uppercase">MinIO Object Storage</h3>
                        <p class="font-label text-xs text-primary-fixed-dim tracking-[0.2em] uppercase mt-2">Web Architecture • Optimization</p>
                    </div>
                </div>

                <div class="md:col-span-7 group relative overflow-hidden rounded-xl aspect-[16/7] bg-surface-container md:-mt-12">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-all duration-1000" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD5Tw-NoS1ag5LVeBgjqUrjMAu5W_JgzIOntgMfPlbIW5xQoDqrhPPEJn-o9CfnnOKfcnjaNFw2tV1MwX-NHD4NLlNtujQGyTZaUTLgXtBQY5URJha4ovPCWcXH05QnbvdnkJ5_Yw9Xwgxu5soOnT5duKSOpzXAlwqYNthrFMrwa8SJ58d3E78aDMP1fcLNEJzI_WGPwwHuVoZ74KR_-th_X7C-zYl53fb97C25HeYy2_nRN1yIa1CTAjFSkTUFwoQNDpF_Vvp99nk" alt="Suara Yang Terbungkam"/>
                    <div class="absolute inset-0 glass-panel flex flex-col justify-end p-12 opacity-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="absolute top-8 right-8">
                            <span class="material-symbols-outlined text-4xl text-white">play_circle</span>
                        </div>
                        <h3 class="font-headline text-3xl font-bold uppercase tracking-tighter">Suara yang Terbungkam</h3>
                        <p class="font-label text-xs text-secondary tracking-widest uppercase mt-1">Video Production • Event Documentation</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-32 bg-surface-container-low overflow-hidden relative">
        <div class="relative z-10 px-8 max-w-4xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-headline font-bold uppercase tracking-tight mb-8">Have a project in mind?</h2>
            <button class="px-10 py-5 bg-primary text-on-primary-container rounded-full font-label font-black uppercase tracking-widest text-sm hover:scale-105 transition-all">
                Let's Collaborate
            </button>
        </div>
    </section>
</main>
@endsection