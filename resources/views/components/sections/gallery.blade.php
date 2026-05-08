@props([
    'title' => 'Galeri Hasil Kerja Nyata',
    'subtitle' => 'DOKUMENTASI LAPANGAN',
    'items' => [],
])

@php
    // Mapping data agar path gambar menjadi URL lengkap yang bisa dibaca browser
    $formattedItems = collect($items)->map(function ($item) {
        $images = is_array($item->images) ? $item->images : json_decode($item->images, true);
        $imageName = $images[0] ?? 'default.webp';

        return [
            'title' => $item->title,
            'category' => $item->category,
            'location' => $item->location,
            'img' => asset('images/projects/' . $imageName), // URL LENGKAP
        ];
    });
@endphp

<section id="gallery" x-data="{
    activeCategory: 'all',
    items: {{ $formattedItems->toJson() }},
    modalOpen: false,
    currentIndex: 0,
    get filteredItems() {
        if (this.activeCategory === 'all') return this.items;
        return this.items.filter(item => item.category === this.activeCategory);
    },
    openModal(idx) {
        this.currentIndex = idx;
        this.modalOpen = true;
        document.body.style.overflow = 'hidden';
    },
    closeModal() {
        this.modalOpen = false;
        document.body.style.overflow = 'auto';
    },
    next() {
        this.currentIndex = (this.currentIndex + 1) % this.filteredItems.length;
    },
    prev() {
        this.currentIndex = (this.currentIndex - 1 + this.filteredItems.length) % this.filteredItems.length;
    }
}" @keydown.escape.window="closeModal()"
    @keydown.left.window="if(modalOpen) prev()" @keydown.right.window="if(modalOpen) next()"
    {{ $attributes->merge(['class' => 'py-32 bg-stone-50 overflow-hidden']) }}>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-10 mb-16">
            <div class="max-w-2xl">
                <x-section-heading :title="$title" :subtitle="$subtitle" align="left" />
            </div>

            <div class="flex items-center">
                <div
                    class="inline-flex bg-white/40 backdrop-blur-xl p-1.5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex items-center gap-1">
                        @foreach (['all' => 'Terbaru', 'Residential' => 'Residential', 'Commercial' => 'Commercial'] as $key => $label)
                            <button @click="activeCategory = '{{ $key }}'"
                                :class="activeCategory === '{{ $key }}' ? 'text-white bg-primary' :
                                    'text-secondary/40 hover:text-primary'"
                                class="px-6 py-3 rounded-xl font-black text-[9px] uppercase tracking-widest transition-all duration-300">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <template x-for="(item, index) in filteredItems" :key="index">
                <div @click="openModal(index)"
                    class="group relative overflow-hidden rounded-[2rem] shadow-xl hover:shadow-primary/30 transition-all duration-700 cursor-pointer aspect-square bg-gray-200">

                    <img :src="item.img" :alt="item.title"
                        class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-secondary/90 via-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-8">
                        <span class="text-primary text-[10px] font-black uppercase mb-2" x-text="item.category"></span>
                        <h4 class="text-white font-black text-xl mb-4" x-text="item.title"></h4>
                        <p class="text-white/60 text-xs" x-text="item.location"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <template x-teleport="body">
        <div x-show="modalOpen" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak>
            <div class="absolute inset-0 bg-secondary/95 backdrop-blur-2xl" @click="closeModal()"></div>

            <div class="relative w-full max-w-4xl z-10 flex flex-col gap-6" x-show="modalOpen">
                <div class="flex justify-between items-center text-white">
                    <div>
                        <h3 class="font-black text-2xl" x-text="filteredItems[currentIndex]?.title"></h3>
                        <p class="text-primary text-xs uppercase" x-text="filteredItems[currentIndex]?.location"></p>
                    </div>
                    <button @click="closeModal()" class="text-3xl">&times;</button>
                </div>

                <div
                    class="relative aspect-[9/16] h-[70vh] mx-auto rounded-[2rem] overflow-hidden border-4 border-white/10 shadow-2xl">
                    <img :src="filteredItems[currentIndex]?.img" class="w-full h-full object-cover">

                    <button @click="prev()"
                        class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-black/20 rounded-full text-white">❮</button>
                    <button @click="next()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-black/20 rounded-full text-white">❯</button>
                </div>
            </div>
        </div>
    </template>
</section>
