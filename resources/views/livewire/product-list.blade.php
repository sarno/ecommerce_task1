<div class="p-6">
    @livewire('product-create')
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Daftar Produk ({{ $productCount }})</h2>

        <div class="flex space-x-2">
            <input
                type="text"
                placeholder="Cari produk..."
                wire:model.defer="search"
                wire:keydown.enter="performSearch"
                class="border rounded px-3 py-2 w-64" />


            <button
                wire:click="$dispatch('create')"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah
            </button>
        </div>
    </div>

    @if (session()->has('message'))
    <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
        {{ session('message') }}
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 border">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Gambar</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 cursor-pointer" wire:click="sortBy('name')">
                        Nama
                        @if($sortField == 'name')
                        <span>{{ $sortDirection == 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 cursor-pointer" wire:click="sortBy('category_id')">
                        Kategori
                        @if($sortField == 'category_id')
                        <span>{{ $sortDirection == 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 cursor-pointer" wire:click="sortBy('price')">
                        Harga
                        @if($sortField == 'price')
                        <span>{{ $sortDirection == 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($products as $product)
                <tr>
                    <td class="px-4 py-2">{{ $loop->iteration + $products->firstItem() - 1 }}</td>
                    <td class="px-4 py-2">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-6 w-12 object-cover rounded">
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-2">{{ $product->name }}</td>
                    <td class="px-4 py-2">{{ $product->category->name ?? '-' }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($product->price,0,',','.') }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <!-- <button wire:click="editProduct({{ $product->id }})" class="bg-yellow-400 text-white px-2 py-1 rounded hover:bg-yellow-500">Edit</button> -->
                        <button
                            wire:click="$dispatch('editProduct', { id: {{ $product->id }} })"
                            class="bg-yellow-400 text-white px-2 py-1 rounded hover:bg-yellow-500">
                            Edit
                        </button>

                        <button
                            wire:click="delete({{ $product->id }})"
                            wire:confirm="Yakin hapus produk ini?"
                            class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                            Delete
                        </button>
                    </td>
                </tr>

                @if ($confirmingDeleteId === $product->id)
                <tr>
                    <td colspan="5" class="px-4 py-2 text-center bg-red-50">
                        Yakin hapus produk ini?
                        <button
                            wire:click="delete({{ $product->id }})"
                            class="bg-red-700 text-white px-2 py-1 rounded ml-2">
                            Ya
                        </button>
                        <button
                            wire:click="$set('confirmingDeleteId', null)"
                            class="bg-gray-400 text-white px-2 py-1 rounded ml-2">
                            Batal
                        </button>
                    </td>
                </tr>
                @endif

                @empty
                <tr>
                    <td colspan="5" class="px-4 py-2 text-center text-gray-500">
                        @if($search) Maaf, '{{ $search }}' tidak ditemukan. @else Belum ada data produk. @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>

</div>