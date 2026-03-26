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

   <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8">
        @php
            // 4 Pola asimetris bawaan dari desain portofolio kamu
            $gridPatterns = [
                'md:col-span-8 aspect-[16/9]',               // Pola 1: Lebar & Besar
                'md:col-span-4 aspect-[4/5] mt-12 md:mt-24', // Pola 2: Tinggi di sebelah kanan
                'md:col-span-5 aspect-square',               // Pola 3: Kotak Presisi di kiri
                'md:col-span-7 aspect-[16/7] md:-mt-12',     // Pola 4: Sangat lebar di kanan bawah
            ];
        @endphp

        @forelse($projects as $index => $project)
            @php
                // Memutar pola secara otomatis jika jumlah proyek lebih dari 4
                $pattern = $gridPatterns[$index % count($gridPatterns)];
            @endphp

            <div class="{{ $pattern }} group relative overflow-hidden rounded-xl bg-surface-container">
                <img class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700 ease-out" 
                    src="{{ asset('storage/' . $project->image_path) }}" 
                    alt="{{ $project->title }}"/>
                
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 p-8 md:p-12 flex flex-col justify-end">
                    
                    <span class="font-label text-secondary text-xs font-bold tracking-[0.2em] mb-2 uppercase">
                        {{ $project->category }} 
                        @if($project->client_name)
                            • {{ $project->client_name }}
                        @endif
                    </span>
                    
                    <h3 class="font-headline text-3xl md:text-4xl font-bold uppercase tracking-tight text-white mb-4">
                        {{ $project->title }}
                    </h3>
                    
                    <div class="flex items-center gap-4">
                        <span class="w-12 h-[2px] bg-primary"></span>
                        <a href="/work/{{ $project->slug }}" class="font-label text-sm text-white/70 hover:text-white transition-colors cursor-pointer inline-block">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-12 py-32 flex flex-col items-center justify-center text-center">
                <span class="material-symbols-outlined text-6xl text-outline-variant mb-4">folder_open</span>
                <h2 class="font-headline text-3xl text-white font-bold uppercase tracking-widest">No Projects Yet</h2>
                <p class="text-on-surface-variant mt-2">Upload your first masterpiece via the Filament Dashboard.</p>
            </div>
        @endforelse
    </div>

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