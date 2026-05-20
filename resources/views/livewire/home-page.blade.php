<div>
    <!-- hero section start -->
<div class="relative w-full h-screen overflow-hidden">

    {{-- Background Image --}}
    <div class="absolute inset-0 z-0">
        <img 
            src="{{ asset('storage/assets_prana/bg1.png') }}" 
            alt="background"
            class="w-full h-full object-cover object-center">
        {{-- Overlay navy gradient --}}
    </div>

    {{-- Konten --}}
    <div class="relative z-10 max-w-[85rem] mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
        <div class="max-w-2xl">

            {{-- Badge --}}
            <span class="inline-block mb-4 px-3 py-1 text-xs font-medium text-yellow-400 border border-yellow-400/40 rounded-full bg-yellow-400/10">
                ✦ Kerajinan Tangan Pilihan Indonesia
            </span>

            <h1 class="text-1xl sm:text-2xl lg:text-3xl font-bold text-white leading-tight mb-4">
                Hiasi Rumah Anda <br>
                dengan <span class="text-blue-600">Prana</span><span class="text-yellow-400">Craft</span>
            </h1>

            <p class="text-lg text-gray-300 mb-8 max-w-lg">
                Temukan kerajinan keramik, anyaman, dan kayu berkualitas tinggi dari pengrajin lokal terbaik.
            </p>
            {{-- Buttons --}}
            <div class="flex flex-wrap gap-3 mb-10">
                <a href="/register"
                    class="py-3 px-6 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-yellow-500 text-blue-950 hover:bg-yellow-600 transition">
                    Belanja Sekarang
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
                </a>
                <a href="/products"
                    class="py-3 px-6 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-white/30 text-white hover:bg-white/10 transition">
                    Lihat Produk
                </a>
            </div>

            <div class="flex items-center gap-2">

            <!-- Instagram -->
            <a class="w-10 h-10 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-white hover:bg-white/10" href="https://www.instagram.com/pranacraft/">
                <svg class="flex-shrink-0 w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.059 1.689.073 4.948.073 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
            </a>

            <!-- WhatsApp -->
            <a class="w-10 h-10 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-white hover:bg-white/10" href="https://wa.me/6289675836300?text=Halo%20PranaCraft%2C%20saya%20ingin%20bertanya%20tentang%20produk%20ini">
                <svg class="flex-shrink-0 w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                </svg>
            </a>

            </div>

            <!-- <div class="flex flex-wrap gap-8">
                <div>
                    <div class="text-2xl font-bold text-white">500+</div>
                    <div class="text-sm text-gray-400">Produk Tersedia</div>
                </div>
                <div class="w-px bg-white/20"></div>
                <div>
                    <div class="text-2xl font-bold text-white">12k+</div>
                    <div class="text-sm text-gray-400">Pelanggan Puas</div>
                </div>
                <div class="w-px bg-white/20"></div>
                <div>
                    <div class="text-2xl font-bold text-white">4.8 ★</div>
                    <div class="text-sm text-gray-400">Rating Google</div>
                </div>
            </div> -->

        </div>
    </div>

</div>
<!-- hero section end -->

    <!--kerajinan start-->
        <section class="py-20">
            <div class="max-w-xl mx-auto">
                <div class="text-center ">
                <div class="relative flex flex-col items-center">
                    <h1 class="text-5xl font-bold text-blue-900"> Berbagai Jenis<span class="text-yellow-400"> Kerajinan
                    </span> </h1>
                    <div class="flex w-40 mt-2 mb-6 overflow-hidden rounded">
                    <div class="flex-1 h-2 bg-blue-200">
                    </div>
                    <div class="flex-1 h-2 bg-blue-400">
                    </div>
                    <div class="flex-1 h-2 bg-blue-600">
                    </div>
                    </div>
                </div>
                <p class="mb-12 text-base text-center">
                    Temukan Kerajinan yang cocok untuk dekorasi mu!
                </p>
                </div>
            </div>
            <div class="justify-center max-w-6xl px-4 py-4 mx-auto lg:py-0">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-4 md:grid-cols-2">

                @foreach ($jeniskerajinans as $jeniskerajinan)
                <div class="bg-white rounded-lg shadow-md dark:bg-gray-800" wire:key="{{ $jeniskerajinan->id }}">
                    <a href="/products?selected_jeniskerajinans[0]={{ $jeniskerajinan->id }}" class="">
                    <img src="{{ url('storage', $jeniskerajinan->image) }}" alt="{{ $jeniskerajinan->name }}" class="object-cover w-full h-64 rounded-t-lg">
                    </a>
                    <div class="p-5 text-center">
                    <a href="" class="text-2xl font-bold tracking-tight text-gray-900 dark:text-gray-300">
                        {{ $jeniskerajinan->name }}
                    </a>
                    </div>
                </div>
                @endforeach

                </div>
            </div>
        </section>
    <!--kerajinan end-->

    <!--category start-->
        <div class="bg-white py-20">
        <div class="max-w-xl mx-auto">
        <div class="text-center ">
        <div class="relative flex flex-col items-center">
            <h1 class="text-5xl font-bold text-blue-900"> Search <span class="text-yellow-400"> Kategori
            </span> </h1>
            <div class="flex w-40 mt-2 mb-6 overflow-hidden rounded">
            <div class="flex-1 h-2 bg-blue-200">
            </div>
            <div class="flex-1 h-2 bg-blue-400">
            </div>
            <div class="flex-1 h-2 bg-blue-600">
            </div>
            </div>
        </div>
        <p class="mb-12 text-base text-center text-black">
            Berbagai pilihan kategori yang sesuai dengan kebutuhanmu
        </p>
        </div>
    </div>

    <div class="max-w-[85rem] px-4 sm:px-6 lg:px-8 mx-auto">
        <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-6">

        @foreach ($categories as $category)
        <a class="group flex flex-col bg-white border shadow-sm rounded-xl hover:shadow-md transition dark:bg-slate-900 dark:border-gray-800 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600" href="/products?selected_categories[0]={{ $category->id }}" wire:key="{{ $category->id }}">
            <div class="p-4 md:p-5">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                <img class="h-[2.375rem] w-[2.375rem] rounded-full" src="{{ url('storage', $category->image) }}" alt="{{ $category->name }}">
                <div class="ms-3">
                    <h3 class="group-hover:text-blue-600 font-semibold text-gray-800 dark:group-hover:text-gray-400 dark:text-gray-200">
                    {{ $category->name }}
                    </h3>
                </div>
                </div>
                <div class="ps-3">
                <svg class="flex-shrink-0 w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
                </div>
            </div>
            </div>
        </a>
        @endforeach

        </div>
    </div>

    </div>
    <!--category end-->

    <!--Galeri Produk Start-->
        <section class="py-20 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

                {{-- Header --}}
                <div class="text-center mb-12">
                    <div class="relative flex flex-col items-center">
                        <h1 class="text-5xl font-bold text-blue-900">Galeri <span class="text-yellow-400">Produk</span></h1>
                        <div class="flex w-40 mt-2 mb-6 overflow-hidden rounded">
                            <div class="flex-1 h-2 bg-blue-200"></div>
                            <div class="flex-1 h-2 bg-blue-400"></div>
                            <div class="flex-1 h-2 bg-blue-900"></div>
                        </div>
                    </div>
                    <p class="text-base text-center max-w-xl mx-auto">
                        Koleksi kerajinan tangan pilihan kami, dibuat dengan penuh cinta oleh pengrajin lokal terbaik.
                    </p>
                </div>

                {{-- Grid Galeri --}}
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">

                    <div class="overflow-hidden rounded-xl aspect-square">
                        <img src="{{ asset('storage/assets_prana/galeri1.png') }}" 
                            class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <div class="overflow-hidden rounded-xl aspect-square">
                        <img src="{{ asset('storage/assets_prana/galeri2.png') }}" 
                            class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <div class="overflow-hidden rounded-xl aspect-square">
                        <img src="{{ asset('storage/assets_prana/galeri3.png') }}" 
                            class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <div class="overflow-hidden rounded-xl aspect-square">
                        <img src="{{ asset('storage/assets_prana/galeri4.png') }}" 
                            class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <div class="overflow-hidden rounded-xl aspect-square">
                        <img src="{{ asset('storage/assets_prana/galeri5.png') }}" 
                            class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <div class="overflow-hidden rounded-xl aspect-square">
                        <img src="{{ asset('storage/assets_prana/galeri6.png') }}" 
                            class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>

                </div>
            </div>
        </section>
    <!--Galeri Produk End-->

</div>
