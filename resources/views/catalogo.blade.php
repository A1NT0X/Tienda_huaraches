@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
    <div x-data="productModal()" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-display font-bold text-gray-800">Nuestros Huaraches</h1>
            <div class="w-24 h-1 bg-amber-500 mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($productos as $producto)
                <div class="group bg-white rounded-xl shadow-md overflow-hidden card-hover transition-all duration-300">
                    <div class="h-48 overflow-hidden">
                        @if($producto->image)
                            <img src="{{ Storage::url($producto->image) }}" alt="{{ $producto->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <img src="https://via.placeholder.com/300?text=Huarache" alt="{{ $producto->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-semibold text-xl">{{ $producto->name }}</h3>
                        <p class="text-amber-600 font-bold text-lg mt-2">${{ number_format($producto->price, 2) }}</p>
                        <!-- Línea de stock eliminada para coincidir con el dashboard -->

                        @if($producto->stock > 0)
                            <button @click="openModal({
                                    id: {{ $producto->id }},
                                    name: '{{ addslashes($producto->name) }}',
                                    description: '{{ addslashes($producto->description) }}',
                                    price: {{ $producto->price }},
                                    stock: {{ $producto->stock }},
                                    image: '{{ $producto->image ? Storage::url($producto->image) : '' }}'
                                })"
                                class="mt-4 w-full bg-gradient-to-r from-amber-500 to-amber-600 text-white py-2 rounded-lg hover:shadow-lg transition-all duration-200 transform hover:scale-[1.02]">
                                Ver detalles
                            </button>
                        @else
                            <div class="mt-4 w-full bg-gray-100 text-gray-400 py-2 rounded-lg text-sm font-medium text-center">
                                Agotado
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500">No hay productos disponibles en este momento.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $productos->links() }}
        </div>

        <!-- Modal de producto (con descripción) -->
        <div x-show="show" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            style="display: none;">
            <div class="bg-white rounded-xl max-w-md w-full mx-4 overflow-hidden shadow-2xl transform transition-all">
                <div class="relative">
                    <button @click="closeModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                    <div class="p-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-24 h-24 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden">
                                <img x-bind:src="selectedProduct.image" class="w-full h-full object-cover" alt="Producto">
                            </div>
                            <div>
                                <h3 class="text-xl font-bold" x-text="selectedProduct.name"></h3>
                                <p class="text-amber-600 font-bold" x-text="'$' + selectedProduct.price.toFixed(2)"></p>
                                <p class="text-sm text-gray-500" x-text="'Stock disponible: ' + selectedProduct.stock"></p>
                            </div>
                        </div>

                        <!-- Descripción del producto -->
                        <div class="mt-4">
                            <h4 class="font-semibold text-gray-700">Descripción:</h4>
                            <p class="text-gray-600 text-sm mt-1"
                                x-text="selectedProduct.description || 'Sin descripción disponible'"></p>
                        </div>

                        <div class="mt-4">
                            <label class="block text-gray-700 font-medium mb-2">Cantidad:</label>
                            <div class="flex items-center space-x-3">
                                <button @click="decrement"
                                    class="w-10 h-10 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold">-</button>
                                <span x-text="cantidad" class="text-xl font-semibold w-12 text-center"></span>
                                <button @click="increment"
                                    class="w-10 h-10 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold">+</button>
                            </div>
                            <p class="text-xs text-red-500 mt-2" x-show="cantidad > selectedProduct.stock">No hay suficiente
                                stock</p>
                        </div>

                        <div class="mt-6 flex flex-col space-y-3 sm:flex-row sm:space-y-0 sm:space-x-3">
                            <button @click="addToCart"
                                class="flex-1 bg-amber-600 text-white py-2 rounded-lg hover:bg-amber-700 transition">
                                Agregar al carrito
                            </button>
                            <button @click="buyNow"
                                class="flex-1 bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                                Comprar ahora
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
        function productModal() {
            return {
                show: false,
                cantidad: 1,
                selectedProduct: {
                    id: null,
                    name: '',
                    description: '',
                    price: 0,
                    stock: 0,
                    image: ''
                },
                openModal(product) {
                    this.selectedProduct = product;
                    this.cantidad = 1;
                    this.show = true;
                },
                closeModal() {
                    this.show = false;
                    this.selectedProduct = { id: null, name: '', description: '', price: 0, stock: 0, image: '' };
                    this.cantidad = 1;
                },
                increment() {
                    if (this.cantidad < this.selectedProduct.stock) {
                        this.cantidad++;
                    }
                },
                decrement() {
                    if (this.cantidad > 1) {
                        this.cantidad--;
                    }
                },
                addToCart() {
                    if (this.cantidad > this.selectedProduct.stock) {
                        alert('Stock insuficiente');
                        return;
                    }
                    fetch('/carrito/agregar/' + this.selectedProduct.id, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ cantidad: this.cantidad })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('✅ Producto agregado al carrito');
                                if (window.updateCartCount) window.updateCartCount(data.total_items);
                                this.closeModal();
                            } else {
                                alert('❌ ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error(error);
                            alert('Ocurrió un error al agregar al carrito');
                        });
                },
                buyNow() {
                    if (this.cantidad > this.selectedProduct.stock) {
                        alert('Stock insuficiente');
                        return;
                    }
                    fetch('/carrito/agregar/' + this.selectedProduct.id, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ cantidad: this.cantidad })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                window.location.href = '{{ route("checkout") }}';
                            } else {
                                alert('❌ ' + data.message);
                            }
                        })
                        .catch(error => {
                            alert('Error al procesar la compra');
                        });
                }
            }
        }
    </script>
@endsection