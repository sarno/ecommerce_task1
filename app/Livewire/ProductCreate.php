<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductCreate extends Component
{
    use WithFileUploads;

    public $name, $description, $price, $category_id, $image;
    public $editingId = null;

    protected $listeners = ['editProduct' => 'loadProduct'];

    public $isOpen;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'nullable|exists:categories,id',
        'image' => 'nullable|image|max:2048',
    ];

    #[On('create')]
    public function create()
    {
        $this->isOpen = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('products', 'public');
        }

        if ($this->editingId) {
            Product::findOrFail($this->editingId)->update($data);
            $this->dispatch('refresh', 'Data berhasil disimpan');
        } else {
            Product::create($data);
            $this->dispatch('refresh', 'Data berhasil disimpan');
        }

        $this->resetExcept('editingId');
        $this->dispatch('productSaved');
    }

    public function loadProduct($id)
    {
        $product = Product::findOrFail($id);
        $this->editingId = $id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->category_id = $product->category_id;
        $this->image = null;

        $this->isOpen = true;
    }

    public function render()
    {
        return view('livewire.product-create', [
            'categories' => Category::all(),
        ]);
    }
}
