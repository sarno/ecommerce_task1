<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = null;
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $deletingId = null;

    public $confirmingDeleteId = null;



    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;

        $this->resetPage();
    }

    #[On('refresh')]
    public function refresh(string $message = 'Berhasil')
    {
        $this->dispatch('swal:modal', [
            'type' => 'success',
            'title' => $message,
            'text' => '',
        ]);

        $this->search = '';
    }

    #[On('error')]
    public function error(string $message = 'Terjadi kesalahan')
    {
        $this->dispatch('swal:modal', [
            'type' => 'error',
            'title' => $message,
            'text' => '',
        ]);
    }

    #[On('delete')]
    public function delete(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->delete();

        $this->dispatch('swal:modal', [
            'type' => 'success',
            'title' => 'Produk berhasil dihapus',
            'text' => '',
        ]);
    }

    public function confirmDelete($id)
    {
        $this->confirmingDeleteId = $id;
    }

    public function performSearch()
    {
        $this->resetPage();
    }


    public function render()
    {
        $products = Product::with('category')
            ->when($this->search, function ($q) {
                $q->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('price', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        $productCount = $products->total();

        return view('livewire.product-list', [
            'products' => $products,
            'productCount' => $productCount,
        ])->layout('layouts.app');
    }
}
