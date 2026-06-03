<?php

namespace App\Livewire\Vendor;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ManageProducts extends Component
{
    use WithPagination, WithFileUploads;

    public $name, $description, $price, $stock, $product_id, $image;
    public $isEditMode = false;
    public $existingImage = null;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ];
    }

    public function resetInput()
    {
        $this->name = '';
        $this->description = '';
        $this->price = '';
        $this->stock = '';
        $this->product_id = null;
        $this->image = null;
        $this->existingImage = null;
        $this->isEditMode = false;
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function store()
    {
        $this->validate();

        $imagePath = null;
        if ($this->image) {
            $imagePath = $this->image->store('products', 'public');
        }

        Product::create([
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'user_id' => Auth::id(),
            'image' => $imagePath,
        ]);

        session()->flash('message', 'Producto creado exitosamente.');
        $this->resetInput();
    }

    public function edit($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        $this->product_id = $product->id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->existingImage = $product->image;
        $this->isEditMode = true;
        $this->image = null;
    }

    public function update()
    {
        $this->validate();

        $product = Product::where('user_id', Auth::id())->findOrFail($this->product_id);
        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
        ];

        if ($this->image) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $this->image->store('products', 'public');
        }

        $product->update($data);
        session()->flash('message', 'Producto actualizado.');
        $this->resetInput();
    }

    public function delete($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        session()->flash('message', 'Producto eliminado.');
    }

    public function render()
    {
        $products = Product::where('user_id', Auth::id())->latest()->paginate(10);
        return view('livewire.vendor.manage-products', compact('products'));
    }
}