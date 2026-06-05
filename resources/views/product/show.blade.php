<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Produk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-auto object-cover rounded shadow">
                    @else
                        <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded text-gray-400">Tidak ada gambar</div>
                    @endif
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                    <p class="text-xl font-semibold text-blue-600 mb-4">{{ $product->format_price }}</p>
                    
                    <div class="mb-4">
                        <h4 class="text-sm font-bold text-gray-500 uppercase">Deskripsi</h4>
                        <p class="text-gray-700 mt-1 whitespace-pre-line">{{ $product->descriptions }}</p>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-gray-500 uppercase">Sisa Stok</h4>
                        <p class="text-gray-700 mt-1 font-medium">{{ $product->stock }} unit</p>
                    </div>

                    <a href="{{ route('product.index') }}" class="bg-gray-500 text-white font-bold py-2 px-4 rounded">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>