<div>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        @if(session()->has('message'))
            <div class="bg-green-100 p-2 rounded mb-4">{{ session('message') }}</div>
        @endif

        <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}" enctype="multipart/form-data" class="mb-6 p-4 border rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nombre</label>
                    <input type="text" wire:model="name" class="w-full border rounded p-2">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Precio ($)</label>
                    <input type="number" step="0.01" wire:model="price" class="w-full border rounded p-2">
                    @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Stock</label>
                    <input type="number" wire:model="stock" class="w-full border rounded p-2">
                    @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Imagen (JPG, PNG, hasta 2MB)</label>
                    <input type="file" wire:model="image" class="w-full border rounded p-2">
                    @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    @if($isEditMode && $existingImage)
                        <div class="mt-2">
                            <img src="{{ Storage::url($existingImage) }}" class="h-16 w-16 object-cover rounded border">
                            <p class="text-xs text-gray-500">Imagen actual</p>
                        </div>
                    @endif
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Descripción</label>
                    <textarea wire:model="description" rows="3" class="w-full border rounded p-2"></textarea>
                    @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded">{{ $isEditMode ? 'Actualizar' : 'Crear' }}</button>
                @if($isEditMode)
                    <button type="button" wire:click="resetInput" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">Cancelar</button>
                @endif
            </div>
        </form>

        <h3 class="text-xl font-semibold mt-6 mb-4">Listado de Productos</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="border-b">
                        <th>ID</th><th>Imagen</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Descripción</th><th>Vendedor ID</th><th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="border-b">
                        <td class="py-2">{{ $product->id }}</td>
                        <td class="py-2">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" class="h-10 w-10 object-cover rounded">
                            @else
                                <span class="text-gray-400 text-xs">Sin foto</span>
                            @endif
                        </td>
                        <td class="py-2">{{ $product->name }}</td>
                        <td class="py-2">${{ number_format($product->price, 2) }}</td>
                        <td class="py-2">{{ $product->stock }}</td>
                        <td class="py-2">{{ Str::limit($product->description, 50) }}</td>
                        <td class="py-2">{{ $product->user_id }}</td>
                        <td class="py-2">
                            <button wire:click="edit({{ $product->id }})" class="text-blue-600">Editar</button>
                            <button wire:click="delete({{ $product->id }})" onclick="confirm('¿Eliminar?')||event.stopImmediatePropagation()" class="text-red-600 ml-2">Eliminar</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </div>
</div>