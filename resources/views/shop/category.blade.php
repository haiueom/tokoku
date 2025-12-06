<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Kategori {{ $category->name }} - Tokoku</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
            rel="stylesheet">
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    </head>
    <body class="flex min-h-screen flex-col bg-gray-50 text-gray-800">

        <nav class="sticky top-0 z-50 border-b border-gray-100 bg-white/80 backdrop-blur-md">
            <div class="container mx-auto flex h-16 items-center px-4">
                <a href="{{ route('home') }}"
                    class="group flex items-center text-gray-500 transition hover:text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="mr-2 h-5 w-5 transform transition group-hover:-translate-x-1" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="font-medium">Kembali ke Semua Produk</span>
                </a>
            </div>
        </nav>

        <header class="border-b border-gray-100 bg-white py-12">
            <div class="container mx-auto px-4 text-center">
                <span class="mb-2 block text-sm font-bold uppercase tracking-wider text-blue-600">Kategori
                    Belanja</span>
                <h1 class="text-3xl font-extrabold text-gray-900 md:text-4xl">
                    {{ $category->name }}
                </h1>
                <p class="mt-2 text-gray-500">Menampilkan {{ $products->count() }} produk</p>
            </div>
        </header>

        <main class="container mx-auto grow px-4 py-12">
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
                                <div class="flex h-full flex-col items-center justify-center text-gray-400"><span
                                        class="text-xs font-medium">No Image</span></div>
                            @endif
                            @if ($product->stock <= 0)
                                <div
                                    class="absolute inset-0 flex items-center justify-center bg-white/60 backdrop-blur-[2px]">
                                    <span
                                        class="rounded-full bg-gray-900 px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm">Stok
                                        Habis</span>
                                </div>
                            @endif
                        </div>
                        <div class="pointer-events-none relative z-20 flex grow flex-col p-4 md:p-5">
                            <h2
                                class="mb-2 line-clamp-2 text-base font-bold leading-snug text-gray-800 transition-colors group-hover:text-blue-600 md:text-lg">
                                {{ $product->name }}</h2>
                            <div class="mt-auto">
                                <div class="mb-1 text-xl font-bold text-gray-900">{{ $product->formatted_price }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <h3 class="text-xl font-bold text-gray-900">Kategori Kosong</h3>
                        <p class="mt-2 text-gray-500">Belum ada produk di kategori ini.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-12">
                {{ $products->links() }}
            </div>

        </main>

        <footer class="border-t border-gray-100 bg-white py-8 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} Tokoku. All rights reserved.
        </footer>
    </body>
</html>
