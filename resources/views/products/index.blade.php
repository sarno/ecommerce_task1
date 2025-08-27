{{-- resources/views/products/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filter & Search --}}
            <div class="p-4 sm:p-6 bg-white shadow sm:rounded-lg">
                <form method="GET" action="{{ route('products.index') }}" class="flex items-center space-x-4">
                    <input type="text"
                        name="search"
                        placeholder="Search products..."
                        value="{{ request('search') }}"
                        class="border rounded p-2 w-1/3">

                    <select name="category" class="border rounded p-2">
                        <option value="">{{ __('All Categories') }}</option>
                        @foreach(App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}"
                            {{ request('category') == $cat->id ? 'selected':'' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>

                    <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        {{ __('Filter') }}
                    </button>

                    @can('isAdmin')
                    <a href="{{ route('products.create') }}"
                        class="ml-auto px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        + {{ __('Add Product') }}
                    </a>
                    @endcan
                </form>
            </div>

            {{-- Product List --}}
            <div class="p-4 sm:p-6 bg-white shadow sm:rounded-lg">
                <table class="min-w-full border border-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Category</th>
                            <th class="px-4 py-2 text-left">Price</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $product->name }}</td>
                            <td class="px-4 py-2">{{ $product->category->name ?? '-' }}</td>
                            <td class="px-4 py-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 flex space-x-2">
                                <a href="{{ route('products.show', $product) }}"
                                    class="text-blue-600 hover:underline">View</a>
                                @can('isAdmin')
                                <a href="{{ route('products.edit', $product) }}"
                                    class="text-yellow-600 hover:underline">Edit</a>
                                <form method="POST"
                                    action="{{ route('products.destroy', $product) }}"
                                    onsubmit="return confirm('Delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">
                                        Delete
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-center text-gray-500">
                                No products found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>