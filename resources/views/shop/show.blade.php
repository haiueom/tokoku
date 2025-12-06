<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $product->name }} - Tokoku</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
            rel="stylesheet">
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    </head>
    <body class="flex min-h-screen flex-col bg-white text-gray-800 antialiased">

        <nav class="sticky top-0 z-50 border-b border-gray-100 bg-white/90 backdrop-blur">
            <div class="container mx-auto flex h-16 items-center px-4">
                <a href="{{ route('home') }}"
                    class="group flex items-center text-sm font-medium text-gray-500 transition hover:text-blue-600">
                    <div class="mr-2 rounded-full p-1 transition group-hover:bg-blue-50">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5 transform transition group-hover:-translate-x-1" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </div>
                    Kembali ke Toko
                </a>
            </div>
        </nav>

        <main class="container mx-auto grow px-4 py-8 md:py-12">
            <div class="items-start lg:grid lg:grid-cols-12 lg:gap-12">

                <div class="mb-8 lg:sticky lg:top-24 lg:col-span-7 lg:mb-0">
                    <div
                        class="group relative aspect-square overflow-hidden rounded-3xl border border-gray-100 bg-gray-100 shadow-sm">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="h-full w-full cursor-zoom-in object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-gray-400">
                                <span class="text-lg font-medium">Gambar Tidak Tersedia</span>
                            </div>
                        @endif

                        @if ($product->stock <= 0)
                            <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/50">
                                <span
                                    class="-rotate-12 transform rounded-full border-4 border-white bg-red-600 px-8 py-3 text-xl font-bold text-white shadow-lg">
                                    HABIS TERJUAL
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col lg:col-span-5">

                    <div class="mb-6 border-b border-gray-100 pb-6">

                        <div class="mb-2">
                            <span
                                class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-blue-700">
                                {{ $product->category->name ?? 'Umum' }}
                            </span>
                        </div>

                        <h1 class="mb-3 text-3xl font-extrabold leading-tight tracking-tight text-gray-900 md:text-4xl">
                            {{ $product->name }}
                        </h1>

                        <div class="mb-4 text-3xl font-bold tracking-tight text-blue-600">
                            {{ $product->formatted_price }}
                        </div>

                        <div>
                            @if ($product->stock > 0)
                                <div
                                    class="inline-flex items-center gap-2 rounded-lg border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-sm font-semibold text-emerald-700">
                                    <span class="relative flex h-2.5 w-2.5">
                                        <span
                                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                        <span
                                            class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                    </span>
                                    Stok Tersedia: {{ $product->stock }} unit
                                </div>
                            @else
                                <div
                                    class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-100 px-3 py-1.5 text-sm font-semibold text-gray-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                                        </path>
                                    </svg>
                                    Stok Habis
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="prose prose-blue prose-lg mb-8 whitespace-pre-line leading-relaxed text-gray-600">
                        {{ $product->description }}
                    </div>

                    <div class="mt-auto">
                        @if ($product->stock > 0)
                            <div class="mb-6 rounded-2xl border border-blue-100 bg-gray-50 p-5">
                                <p class="mb-3 text-sm font-medium text-gray-500">Minat dengan produk ini? Chat Admin
                                    sekarang:</p>

                                {{-- GANTI NOMOR WA DISINI --}}
                                <a href="https://wa.me/6281234567890?text=Halo%20Tokoku,%20saya%20tertarik%20membeli%20*{{ urlencode($product->name) }}*%20seharga%20{{ $product->formatted_price }}%0A%0AApakah%20stok%20masih%20ada?"
                                    target="_blank"
                                    class="group flex w-full transform items-center justify-center rounded-xl bg-[#25D366] px-6 py-4 text-lg font-bold text-white shadow-lg transition-all hover:-translate-y-1 hover:bg-[#20bd5a] hover:shadow-green-500/30">
                                    <svg class="mr-2 h-6 w-6 fill-current" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.506-.669-.514-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.015-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.084 1.757-.718 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                    </svg>
                                    Beli via WhatsApp
                                </a>
                            </div>
                        @else
                            <button disabled
                                class="mb-6 w-full cursor-not-allowed rounded-xl border border-gray-300 bg-gray-200 px-6 py-4 font-bold text-gray-400">
                                Stok Habis
                            </button>
                        @endif

                        <div class="grid grid-cols-3 gap-4 border-t border-gray-100 pt-6">
                            <div class="group text-center">
                                <div
                                    class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600 transition group-hover:bg-blue-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span class="block text-xs font-semibold text-gray-600">Original 100%</span>
                            </div>
                            <div class="group text-center">
                                <div
                                    class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600 transition group-hover:bg-blue-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <span class="block text-xs font-semibold text-gray-600">Fast Response</span>
                            </div>
                            <div class="group text-center">
                                <div
                                    class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600 transition group-hover:bg-blue-100">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                </div>
                                <span class="block text-xs font-semibold text-gray-600">Aman Terpercaya</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <section class="mt-16 border-t border-gray-100 pt-10">
                <h3 class="mb-6 text-2xl font-bold text-gray-900">Produk Lainnya</h3>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ($relatedProducts as $related)
                        <div
                            class="overflow-hidden rounded-xl border border-gray-100 bg-white transition hover:shadow-lg">
                            <a href="{{ route('shop.show', $related->slug) }}">
                                <div class="relative aspect-square bg-gray-100">
                                    <img src="{{ asset('storage/' . $related->image) }}"
                                        class="h-full w-full object-cover">
                                </div>
                                <div class="p-3">
                                    <h4 class="truncate text-sm font-bold text-gray-800">{{ $related->name }}</h4>
                                    <p class="mt-1 text-sm font-bold text-blue-600">{{ $related->formatted_price }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        </main>

        <footer class="border-t border-gray-100 bg-white py-8 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} Tokoku. All rights reserved.
        </footer>

    </body>
</html>
