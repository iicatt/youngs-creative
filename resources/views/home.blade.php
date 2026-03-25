@extends('layouts.app')

@section('title', 'Youngs Creative | Transcending Digital Limits')

@section('content')
<section class="relative h-screen flex items-center justify-center overflow-hidden bg-surface-container-lowest">
    <div class="absolute inset-0 opacity-40">
        <img alt="abstract kinetic video loop visual" class="w-full h-full object-cover" data-alt="abstract liquid metal flowing in dark space with neon violet reflections and cinematic motion blur high contrast" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAQBX3W_Vk2ZdzLjgx69k2QGZY76jUl7TXIkVhdB-5CEYEgzZb8mZ98zueIN5spFmVoEbRO7c0v42KOYkB3HQg_JHlmckBAo3uwQ7z4UsArpR8Ah4A0ytq4VtctYMZdUdwotIBTopXJ6cuPfiaeRBUeMFGy45-qgWedjGr_-24KDZzMkpJHKQuh0mJvqdPYyaWmcCZ3bQTBLqeBnKP1I14TJ7MpzqWFmxzcNqiTyDQCwxXmPJPbuSvX64Af0AC2I4yUO2wECqpZiqA"/>
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-surface/60 to-surface"></div>
    <div class="relative z-10 text-center px-4 max-w-1xl">
        <h1 class="font-headline text-5xl md:text-8xl lg:text-9xl font-black tracking-tighter leading-[0.9] mb-8 bg-clip-text text-transparent bg-gradient-to-r from-white via-primary to-secondary">
            WE DON'T JUST CREATE.<br/>WE TRANSCEND.
        </h1>
        <p class="font-body text-lg md:text-2xl text-on-surface-variant max-w-2xl mx-auto mb-12 font-light tracking-wide">
            Youngs Creative is a multi-disciplinary powerhouse delivering high-performance web solutions, cinematic storytelling, and bold brand identities.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
            <button class="group relative px-12 py-5 bg-primary text-on-primary font-headline font-extrabold rounded-full overflow-hidden transition-all duration-300 hover:scale-105">
                <span class="relative z-10">VIEW OUR WORK</span>
                <div class="absolute inset-0 bg-gradient-to-r from-primary-dim to-tertiary opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </button>
            <button class="px-12 py-5 border-2 border-outline-variant/40 hover:border-secondary transition-colors text-white font-headline font-extrabold rounded-full">
                OUR SERVICES
            </button>
        </div>
    </div>
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce">
        <span class="material-symbols-outlined text-secondary scale-150">expand_more</span>
    </div>
</section>

<section class="py-32 px-8 bg-surface">
    <div class="max-w-[1400px] mx-auto">
        <div class="flex flex-col lg:flex-row justify-between items-end mb-24 gap-8">
            <h2 class="font-headline text-4xl md:text-7xl font-black tracking-tighter max-w-xl leading-none">
                ONE AGENCY. <br/><span class="text-secondary">INFINITE DIMENSIONS.</span>
            </h2>
            <p class="font-body text-on-surface-variant text-lg max-w-sm border-l-2 border-primary-dim pl-6 mb-4">
                We dissolve the boundaries between media to build ecosystems that breathe and convert.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="group relative bg-surface-container h-[500px] overflow-hidden rounded-xl border border-transparent hover:border-primary-dim/30 transition-all duration-500">
                <img alt="cinematic video production" class="absolute inset-0 w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 scale-110 group-hover:scale-100" data-alt="professional film camera on a gimbal in a dark studio setting with neon violet rim lighting and smoke" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA258_mbkIqkW4DZnbr2_7dnkwhxUl1P91Q7YZ3E20XgKE82fQ5SeF2haj9IZarfZqhvGxLdV5RkdbEU8lPqGo3s95R6R0udYlhU4SnNiVyGse0e7xs2jiIw_NMACWyVOKbJjLCrAFk5l1U90VWxplx5m0-dL1lLtqfAEluoKPmQzxr3WJCCc4FdGBvHO4c7eiQ3AZkLnNO95BW_n8W1fc_Ys5T6xJGjZdLipfwq4kByV8ONIkCcaAVfG9z3iB5ma_XFYLoDywq-CQ"/>
                <div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/40 to-transparent"></div>
                <div class="absolute bottom-0 p-8">
                    <span class="material-symbols-outlined text-primary text-4xl mb-4" data-icon="videocam">videocam</span>
                    <h3 class="font-headline text-2xl font-bold mb-2">Photo & Video</h3>
                    <p class="text-on-surface-variant font-light text-sm group-hover:text-white transition-colors">Immersive cinematic visual assets that command attention.</p>
                </div>
            </div>
            <div class="group relative bg-surface-container h-[550px] overflow-hidden rounded-xl border border-transparent hover:border-secondary/30 transition-all duration-500 -mt-8">
                <img alt="brand design process" class="absolute inset-0 w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 scale-110 group-hover:scale-100" data-alt="abstract graphic design compositions with bold typography and vibrant neon colors layered on dark textured background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXR10CwnTYZ3ZpfFQ8A9ZYTeJGUqxaMO-E8VVu5wjFCtgMuNUz48hlwHIfvTFRedVXwAr24L5OdUlyL4Eh4qbfgK-aPYAvfUyEL402L3yqj11fgFEdpDFhjbZpB0L3NZD10SDjzpuFe4bjCnrOrH5oGleCxfaFuW022Vv7g2upEe2EHcpKJJk75npfT15JWzumNXsCRUYKUjfegEGc65rWI8pLVdsyPbxJxMfrnyNZ-aQ3NQCaV2fq2pb_G0o5Ybs1OE-5ykPdKDY"/>
                <div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/40 to-transparent"></div>
                <div class="absolute bottom-0 p-8">
                    <span class="material-symbols-outlined text-secondary text-4xl mb-4" data-icon="brush">brush</span>
                    <h3 class="font-headline text-2xl font-bold mb-2">Branding & Design</h3>
                    <p class="text-on-surface-variant font-light text-sm group-hover:text-white transition-colors">Visual identities forged in the fires of strategy.</p>
                </div>
            </div>
            <div class="group relative bg-surface-container h-[500px] overflow-hidden rounded-xl border border-transparent hover:border-tertiary/30 transition-all duration-500">
                <img alt="web dev concept" class="absolute inset-0 w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 scale-110 group-hover:scale-100" data-alt="high-tech computer code glowing on a monitor with futuristic glass reflections and dark blue atmosphere" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDRiC_a-x4ocoTISBfKHhRh17iXQlOwaXRvvehs4ceQQkTc5Zt5gKIRsvLdDpISuwcSv26Lai28nBzD-xpEdCuzPXCf2Xedh_cc2LGGOVb_axseS_zJh1Sw0pUxAjONiXlT6hUIKwH2kp9qeCYViDfk4_YfSuhEcZdvJaeRrj4IkDWT5k-laRKw6h4rkjnTugOvb5Xk_BpesHzgUyrsPH0XcIwr88vNXAf4x5IE_p7ANhYXyxpem-MqGIQrghPXl5mbmZ-9H2eBx1c"/>
                <div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/40 to-transparent"></div>
                <div class="absolute bottom-0 p-8">
                    <span class="material-symbols-outlined text-tertiary text-4xl mb-4" data-icon="terminal">terminal</span>
                    <h3 class="font-headline text-2xl font-bold mb-2">Web Development</h3>
                    <p class="text-on-surface-variant font-light text-sm group-hover:text-white transition-colors">High-performance digital engines built for scale.</p>
                </div>
            </div>
            <div class="group relative bg-surface-container h-[550px] overflow-hidden rounded-xl border border-transparent hover:border-primary/30 transition-all duration-500 -mt-8">
                <img alt="creative strategy" class="absolute inset-0 w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 scale-110 group-hover:scale-100" data-alt="close-up of a surreal digital eye reflecting a complex network of neon lights and geometric shapes" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgLkg5sck97hT5VBHyma0hh2s9N3Q4KtfFaOl7aiG9GVs-89zpmicHy9H-gh3h80Wg3hbmEuky0ZC-28SNV7-2u1k4U75tLPJfwd3F9escSxCyYwi5fU9KKTduIpahrhKyN1Vn1UXNjd1aEBwLCGB8oW8uwEBamXEBrqftfqRT1J_mTsS7n4xSLfemQHhrdNnuZo8jTNOmUNxHH-pmdyPSmh7Nd6BKCb7QfZ7yOg5tPEj5TxZNH5TVuAqWDuFVBfpO8BvRP6h7mBM"/>
                <div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/40 to-transparent"></div>
                <div class="absolute bottom-0 p-8">
                    <span class="material-symbols-outlined text-primary-fixed text-4xl mb-4" data-icon="lightbulb">lightbulb</span>
                    <h3 class="font-headline text-2xl font-bold mb-2">Creative Direction</h3>
                    <p class="text-on-surface-variant font-light text-sm group-hover:text-white transition-colors">The master thread connecting every creative touchpoint.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-32 px-8 bg-surface-container-low">
    <div class="max-w-[1400px] mx-auto">
        <div class="mb-20 text-center">
            <h2 class="font-headline text-5xl md:text-8xl font-black mb-6 uppercase tracking-tighter">
                PROVEN <span class="text-primary italic">IMPACT.</span><br/>VISUAL EXCELLENCE.
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 h-[1200px] md:h-[900px]">
            <div class="md:col-span-8 relative rounded-2xl overflow-hidden group">
                <img alt="case study 1" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110" data-alt="vibrant abstract 3d shapes in violet and pink hues flowing like silk on a dark reflective surface" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-cyv5fLKwnPzXUT0XvKy7EE85d7Rj5bousF5NiHbYgrAWGPM9LpjxlOVjMO5i_tsO8Jtez-cgLLES8Gn_BpXTTPnqEId7iapNIMj1cMuJxxn0OeNKuSSZ3tSDB8bf9LSUxF7-6SufkX3zZipJuaHArkZS2d2iUeV4kU2XRD-Y-_prv8XaE7rIRHllR-bOHBBSJb2Wn_rknXzO2rChlRWkCKHSs4ElAwWMnD7VDRhBE-XATSdlAEEpN7yH80f5yc4U4NUs5w2UXok"/>
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center surreal-blur">
                    <div class="text-center p-10">
                        <span class="label-md uppercase tracking-[0.3em] text-secondary font-bold">Web Design</span>
                        <h4 class="font-headline text-4xl font-bold mt-2">VIRTUAL ODYSSEY</h4>
                        <button class="mt-8 px-8 py-3 bg-white text-black font-bold rounded-full text-sm">EXPLORE CASE</button>
                    </div>
                </div>
            </div>
            <div class="md:col-span-4 grid grid-rows-2 gap-6">
                <div class="relative rounded-2xl overflow-hidden group">
                    <img alt="case study 2" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110" data-alt="sleek high-fashion editorial photo with dramatic lighting and cybernetic aesthetic elements" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB94aWq9LEBa1g8bcReyrEiC4t_1wNLwv1fDXEJQjuEVBms_1vUFYpVsLW7J4WPfo6bH1WppiB1gWPaZNDhBDDQ9F1QLTw10u3io5W8rtjhs1ux_snTcEoHgXLtv_XUn3aH02jhONwWOma4l1UK9QkETx3w7RAOfqGWOLfQQbP6uSbAaO9rY7-ZeaIuXkaMCegWoZ14qmVrboGQovolsj96j01ldNb3JfR9YyTqvxKDqvnz8cSGdxBGMwRgf_svBJzY_FzaFXfGQrM"/>
                    <div class="absolute inset-0 bg-surface/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-8 surreal-blur">
                        <span class="label-md uppercase tracking-[0.3em] text-primary font-bold">Production</span>
                        <h4 class="font-headline text-2xl font-bold mt-2">NEON PULSE</h4>
                    </div>
                </div>
                <div class="relative rounded-2xl overflow-hidden group">
                    <img alt="case study 3" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110" data-alt="futuristic architectural structure with sharp glass angles and glowing lime green interior lighting at night" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBhSGCygbqtPDQLOh2AKJRZ_zmzRN6_Em1O63VEJEYbH0aYVqg-6GbYVDnofCrRyZwwrdvz_PjGRSjUQMLAc2MXUbmHqRXerxp64w-ZHtROPHMQQZxQLlkvlVnRAtZqu30h1AH8uAHRstz76FKE_5sKuIIn9bEHSs6MYAdoz-lvQPB7m_v_1fHqispoXaCNs1-eIZCipUFrQRtoXEyjJ1O8Yxsj8q8oP-qM34MYloRNgXkMQmlN8sqbcYmmq9r1TdbWiD8rpAQJky0"/>
                    <div class="absolute inset-0 bg-surface/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-8 surreal-blur">
                        <span class="label-md uppercase tracking-[0.3em] text-tertiary font-bold">Brand Architecture</span>
                        <h4 class="font-headline text-2xl font-bold mt-2">SYNTHESIS HQ</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-20 flex justify-center">
            <button class="flex items-center gap-4 group">
                <span class="font-headline text-2xl font-black uppercase border-b-4 border-primary pb-1 group-hover:border-secondary transition-colors">SEE FULL PORTFOLIO</span>
                <span class="material-symbols-outlined text-secondary scale-150 group-hover:translate-x-2 transition-transform" data-icon="arrow_forward">arrow_forward</span>
            </button>
        </div>
    </div>
</section>

<section class="py-40 px-8 relative overflow-hidden bg-surface">
    <div class="absolute top-0 right-0 w-1/2 h-full opacity-20 pointer-events-none">
        <img alt="surrealist art" class="w-full h-full object-cover" data-alt="surreal digital artwork of a giant floating geometric monolith in a desert under a dark violet starry sky" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD4J47BuTjnz7JDYF8AYB1CjHbhrdZ6apv-CvUa62Z9oVJ2xMRmbBd67i-MCWis-E8vDJvmEAC7FJITTSjYc66Ic3ugA7ivE09vf5kcdp6e--cZgW7jrRegYDpL3i7S80LnqtxfMIjvganP0K6lfr_MaAbQqyzWUvBwEIC3Y1yuEMyQDXQPgjnlHE9zpzg_U_sejhAsdJ-HODKYBjFCX7nGlHmt4BpadumzwMJf5mBG3KMuV_3p6OmUmhaOQmQJARbr_0TGQQ9yYBg"/>
    </div>
    <div class="max-w-[1400px] mx-auto relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div>
                <h2 class="font-headline text-5xl md:text-7xl font-black leading-none mb-12">
                    MEET THE <span class="text-primary-dim">ARCHITECTS</span> OF THE <span class="italic text-white">UNEXPECTED.</span>
                </h2>
                <p class="font-body text-xl text-on-surface-variant mb-10 leading-relaxed max-w-lg">
                    We operate at the intersection of logic and dreamscape. Youngs Creative was founded on the radical idea that agencies should be as fluid as the media they master.
                </p>
                <div class="flex items-center gap-8">
                    <div class="flex -space-x-4">
                        <img alt="team member 1" class="w-16 h-16 rounded-full border-4 border-surface" data-alt="portrait of a professional creative man with glasses and artistic style" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD5EsqRdtcdgQsxEutkuSTRctPEkWFplJM0Gh0cAj10sWI1dnSojH2_fHAe_sJXpJvegZKMzlr_KN0kcAQX34Emb8oUynQ1J1V4uhM-4b1PaLOfnJqsJ5aVr0cx1OcXvbXM9U6F6wYV9pkGJQUi3jxvrCp22LOAHVXe3EanUBhohd70co_i5aQh4iq7CVwlwhSGyBPVUslaEn6G-AHdsL1nPIdSPRw1TYly_uc6XbNW97MH6XqOL8jlwaMlhx1u2BIweRell8Xx4BM"/>
                        <img alt="team member 2" class="w-16 h-16 rounded-full border-4 border-surface" data-alt="portrait of a confident woman creative professional with a modern aesthetic" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC9fx1YF9pJDqef2bdErp4PC-T0KH78hWo9o3KgeisWoF_XjpEyHhncgBJUAQ0wImIw5eTGAvgKXX1G9HaDgGlCFKvKbblCDupjradd2YB2NwuTChG2yTuMOP1ChwAsEyioCXDwl0fpq9IjtjOvEqX-QGsXQV2nx2KuE3O9IcOR7Q8TMJC8nKIB5eJnQKiprlSoZer476xtc0-OCEowYjIVjglrglACwBfToLCILj3rb1mmBdoDzGghqRNedtRvdEA9E3KxIGCnGrQ"/>
                        <div class="w-16 h-16 rounded-full border-4 border-surface bg-primary-container flex items-center justify-center font-bold text-on-primary-container">+12</div>
                    </div>
                    <span class="font-label text-sm uppercase tracking-widest text-on-surface-variant">24+ Global Awards</span>
                </div>
            </div>
            <div class="bg-surface-variant/20 backdrop-blur-2xl p-12 rounded-3xl border border-outline-variant/20 shadow-2xl relative overflow-hidden group">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-primary/20 rounded-full blur-[100px] group-hover:bg-secondary/20 transition-colors duration-1000"></div>
                <h3 class="font-headline text-3xl font-bold mb-6 text-white">Our Philosophy</h3>
                <p class="text-on-surface-variant font-body mb-8">
                    "The noise of the digital world is deafening. We don't scream louder; we speak more clearly through superior aesthetics and uncompromising tech."
                </p>
                <div class="h-1 w-20 bg-gradient-to-r from-primary to-secondary mb-12"></div>
                <p class="font-label text-white uppercase font-black tracking-widest">JORDAN YOUNG — FOUNDER</p>
            </div>
        </div>
    </div>
</section>

<section class="py-40 px-8 text-center bg-gradient-to-b from-surface to-surface-container-lowest">
    <h2 class="font-headline text-6xl md:text-9xl font-black mb-16 tracking-tighter hover:text-secondary transition-colors duration-500">
        READY TO <br/>BREAK THE NOISE?
    </h2>
    <button class="px-16 py-8 bg-white text-black font-headline text-3xl font-black rounded-full hover:bg-secondary hover:scale-110 transition-all duration-300">
        LET'S TALK
    </button>
</section>
@endsection