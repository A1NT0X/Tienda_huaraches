<div x-data="{ showAddressForm: false, showCardForm: false }">
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-3xl font-bold mb-6">Finalizar compra</h1>

        @if(session()->has('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}
            </div>
        @endif
        @if(session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Columna de formularios -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Dirección -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-xl font-semibold mb-4">Dirección de envío</h2>
                    @if(isset($addresses) && $addresses->count() > 0)
                        <div class="space-y-2">
                            @foreach($addresses as $addr)
                                <label
                                    class="flex items-start space-x-3 p-2 border rounded-lg mb-2 cursor-pointer hover:bg-gray-50">
                                    <input type="radio" wire:model="selectedAddressId" value="{{ $addr->id }}" class="mt-1">
                                    <div>
                                        <p class="font-medium">{{ $addr->alias ?? 'Dirección' }}</p>
                                        <p class="text-sm text-gray-600">{{ $addr->street }} {{ $addr->number }},
                                            {{ $addr->colony }}, {{ $addr->city }}, {{ $addr->state }} CP {{ $addr->zip_code }}
                                        </p>
                                        @if($addr->phone)
                                            <p class="text-sm text-gray-500">Tel: {{ $addr->phone }}</p>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No tienes direcciones guardadas.</p>
                    @endif

                    <button @click="showAddressForm = !showAddressForm" class="mt-2 text-amber-600 text-sm">+ Agregar
                        nueva dirección</button>

                    <div x-show="showAddressForm" x-cloak class="mt-3 p-4 border rounded-lg bg-gray-50">
                        <div class="grid grid-cols-2 gap-3">
                            <input type="text" wire:model="newAddress.street" placeholder="Calle *"
                                class="border rounded p-2">
                            <input type="text" wire:model="newAddress.number" placeholder="Número *"
                                class="border rounded p-2">
                            <input type="text" wire:model="newAddress.colony" placeholder="Colonia *"
                                class="border rounded p-2 col-span-2">
                            <input type="text" wire:model="newAddress.city" placeholder="Ciudad *"
                                class="border rounded p-2">
                            <input type="text" wire:model="newAddress.state" placeholder="Estado *"
                                class="border rounded p-2">
                            <input type="text" wire:model="newAddress.zip_code" placeholder="Código postal *"
                                class="border rounded p-2">
                            <input type="text" wire:model="newAddress.country" placeholder="País (México)"
                                class="border rounded p-2 col-span-2">
                            <input type="text" wire:model="newAddress.phone" placeholder="Teléfono"
                                class="border rounded p-2 col-span-2">
                        </div>
                        <div class="mt-3 flex gap-2">
                            <button wire:click="saveNewAddress"
                                class="bg-amber-600 text-white px-4 py-2 rounded">Guardar dirección</button>
                            <button @click="showAddressForm = false"
                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded">Cancelar</button>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-xl font-semibold mb-4">Método de pago</h2>
                    @if(isset($cards) && $cards->count() > 0)
                        <div class="space-y-2">
                            @foreach($cards as $card)
                                <label
                                    class="flex items-start space-x-3 p-2 border rounded-lg mb-2 cursor-pointer hover:bg-gray-50">
                                    <input type="radio" wire:model="selectedCardId" value="{{ $card->id }}" class="mt-1">
                                    <div>
                                        <p class="font-medium">{{ $card->card_holder }}</p>
                                        <p class="text-sm text-gray-600">{{ $card->card_number }} - Expira
                                            {{ $card->expiry_month }}/{{ $card->expiry_year }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No tienes tarjetas guardadas.</p>
                    @endif

                    <button @click="showCardForm = !showCardForm" class="mt-2 text-amber-600 text-sm">+ Agregar nueva
                        tarjeta</button>

                    <div x-show="showCardForm" x-cloak class="mt-3 p-4 border rounded-lg bg-gray-50">
                        <div class="grid grid-cols-2 gap-3">
                            <input type="text" wire:model="newCard.card_holder" placeholder="Nombre del titular *"
                                class="border rounded p-2 col-span-2">
                            <input type="text" wire:model="newCard.card_number" maxlength="16"
                                placeholder="Número de tarjeta *" class="border rounded p-2">
                            <input type="text" wire:model="newCard.expiry_month" maxlength="2" placeholder="MM *"
                                class="border rounded p-2">
                            <input type="text" wire:model="newCard.expiry_year" maxlength="4" placeholder="AAAA *"
                                class="border rounded p-2">
                            <input type="text" wire:model="newCard.cvv" maxlength="3" placeholder="CVV *"
                                class="border rounded p-2">
                        </div>
                        <div class="mt-3 flex gap-2">
                            <button wire:click="saveNewCard" class="bg-amber-600 text-white px-4 py-2 rounded">Guardar
                                tarjeta</button>
                            <button @click="showCardForm = false"
                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumen del pedido -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow p-6 sticky top-20">
                    <h2 class="text-xl font-semibold mb-4">Resumen del pedido</h2>
                    @if(isset($cart) && count($cart) > 0)
                        <div class="space-y-2 max-h-60 overflow-y-auto mb-4">
                            @foreach($cart as $item)
                                <div class="flex justify-between text-sm">
                                    <span>{{ $item['name'] }} x{{ $item['cantidad'] }}</span>
                                    <span>${{ number_format($item['price'] * $item['cantidad'], 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="border-t pt-4">
                            <div class="flex justify-between font-bold text-lg">
                                <span>Total</span>
                                <span>${{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                        <button wire:click="placeOrder"
                            class="mt-4 w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Confirmar
                            pedido</button>
                    @else
                        <p class="text-gray-500">Tu carrito está vacío.</p>
                        <a href="{{ route('catalogo') }}" class="mt-4 inline-block text-amber-600">Seguir comprando</a>
                    @endif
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