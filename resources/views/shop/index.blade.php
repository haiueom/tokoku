<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tokoku - Belanja Hemat & Cepat</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
            rel="stylesheet">
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }

            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            /* Sembunyikan scrollbar tapi tetap bisa discroll */
            .hide-scrollbar::-webkit-scrollbar {
                display: none;
            }

            .hide-scrollbar {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }
        </style>
    </head>
    <body class="flex min-h-screen flex-col bg-gray-50 text-gray-800">

        <nav class="sticky top-0 z-50 border-b border-gray-100 bg-white/80 backdrop-blur-md">
            <div class="container mx-auto flex h-16 items-center justify-between px-4">
                <a href="{{ route('home') }}" class="group flex items-center gap-2">
                    <div class="rounded-lg bg-blue-600 p-1.5 text-white shadow-sm transition group-hover:bg-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-gray-900">Tokoku</span>
                </a>

                <form action="{{ route('home') }}" method="GET"
                    class="hidden w-64 rounded-full border border-transparent bg-gray-100 px-4 py-2 shadow-inner transition focus-within:border-blue-300 focus-within:bg-white md:flex">
                    <button type="submit">
                        <svg class="mr-2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari produk..."
                        class="w-full border-none bg-transparent text-sm placeholder-gray-500 outline-none">
                </form>
            </div>
        </nav>

        <header class="border-b border-gray-100 bg-white pb-6 pt-10">
            <div class="container mx-auto mb-8 max-w-2xl px-4 text-center">
                <h1 class="mb-3 text-3xl font-extrabold tracking-tight text-gray-900 md:text-4xl">
                    Temukan Barang Favoritmu
                </h1>
                <p class="text-lg text-gray-500">
                    Kualitas terbaik dengan harga yang bersahabat.
                </p>
            </div>

            <div class="hide-scrollbar container mx-auto overflow-x-auto whitespace-nowrap px-4 pb-2 text-center">
                <a href="{{ route('home') }}"
                    class="mr-2 inline-block rounded-full bg-gray-900 px-5 py-2 text-sm font-medium text-white shadow-md transition hover:bg-gray-800">
                    Semua
                </a>
                @if (isset($categories))
                    @foreach ($categories as $cat)
                        <a href="{{ route('shop.category', $cat->slug) }}"
                            class="mr-2 inline-block rounded-full border border-gray-200 bg-white px-5 py-2 text-sm font-medium text-gray-600 transition hover:border-blue-600 hover:bg-blue-50 hover:text-blue-600">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                @endif
            </div>
        </header>

        <main class="container mx-auto grow px-4 py-10">

            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 md:gap-8 lg:grid-cols-4">
                @forelse($products as $product)
                    <div
                        class="group relative flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

                        <a href="{{ route('shop.show', $product->slug) }}" class="absolute inset-0 z-10"></a>

                        <div class="relative aspect-square overflow-hidden bg-gray-100">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="h-full w-full transform object-cover transition duration-700 ease-out group-hover:scale-110">
                            @else
                                <div class="flex h-full flex-col items-center justify-center text-gray-400">
                                    <svg class="mb-2 h-10 w-10 opacity-50" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span class="text-xs font-medium">No Image</span>
                                </div>
                            @endif

                            @if ($product->stock <= 0)
                                <div
                                    class="absolute inset-0 flex items-center justify-center bg-white/60 backdrop-blur-[2px]">
                                    <span
                                        class="rounded-full bg-gray-900 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm">
                                        Stok Habis
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="pointer-events-none relative z-20 flex grow flex-col p-4 md:p-5">

                            <span class="mb-1 text-[10px] font-bold uppercase tracking-wider text-blue-600">
                                {{ $product->category->name ?? 'Umum' }}
                            </span>

                            <h2
                                class="mb-2 line-clamp-2 text-base font-bold leading-snug text-gray-800 transition-colors group-hover:text-blue-600 md:text-lg">
                                {{ $product->name }}
                            </h2>

                            <div class="mt-auto">
                                <div class="mb-1 text-xl font-bold text-gray-900">
                                    {{ $product->formatted_price }}
                                </div>

                                <div class="flex items-center text-xs md:text-sm">
                                    @if ($product->stock > 0)
                                        <div
                                            class="flex items-center rounded-md bg-emerald-50 px-2 py-1 font-medium text-emerald-600">
                                            <svg class="mr-1.5 h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            Stok: {{ $product->stock }}
                                        </div>
                                    @else
                                        <div class="flex items-center font-medium text-red-500">
                                            <svg class="mr-1.5 h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                            Habis Terjual
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <div class="mb-4 inline-flex rounded-full bg-gray-100 p-6">
                            <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Produk Belum Tersedia</h3>
                        <p class="mx-auto mt-2 max-w-md text-gray-500">Kami sedang menyiapkan stok barang-barang
                            menarik. Silakan kembali lagi nanti.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $products->withQueryString()->links() }}
            </div>

        </main>

        <footer class="mt-auto border-t border-gray-100 bg-white py-8">
            <div class="container mx-auto px-4 text-center">
                <p class="text-sm text-gray-500">&copy; {{ date('Y') }} <span
                        class="font-bold text-gray-700">Tokoku</span>. All rights reserved.</p>
            </div>
        </footer>

    </body>
</html>
