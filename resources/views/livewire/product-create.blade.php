<div>
    @if ($isOpen)
    <div class="p-4 bg-gray-100 rounded">
        <h2 class="text-lg font-bold mb-4">
            {{ $editingId ? 'Edit Produk' : 'Tambah Produk' }}
        </h2>

        <form wire:submit.prevent="save" class="space-y-4">
            <div>
                <label class="block font-semibold">Nama Produk</label>
                <input type="text" wire:model="name" class="w-full border rounded p-2">
                @error('name') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-semibold">Deskripsi</label>
                <textarea wire:model="description" class="w-full border rounded p-2"></textarea>
            </div>

            <div>
                <label class="block font-semibold">Harga</label>
                <input type="number" wire:model="price" class="w-full border rounded p-2">
                @error('price') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-semibold">Kategori</label>
                <select wire:model="category_id" class="w-full border rounded p-2">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold">Gambar</label>
                <input type="file" wire:model="image" class="w-full">
                @if ($image)
                <img src="{{ $image->temporaryUrl() }}" class="h-24 mt-2">
                @endif
            </div>

            <div>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">
                    {{ $editingId ? 'Update' : 'Simpan' }}
                </button>
                @if($editingId)
                <button type="button" wire:click="$set('isOpen', null)" class="px-4 py-2 bg-gray-500 text-blue rounded">
                    Batal
                </button>
                @endif
            </div>
        </form>
    </div>
    @endif

</div>