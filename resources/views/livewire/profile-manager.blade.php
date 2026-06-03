<div x-data="{ activeTab: 'info' }">
    <!-- Mensajes de éxito/error -->
    @if(session()->has('profile_success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('profile_success') }}</div>
    @endif
    @if(session()->has('password_success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('password_success') }}</div>
    @endif
    @if(session()->has('password_error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('password_error') }}</div>
    @endif
    @if(session()->has('address_success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('address_success') }}</div>
    @endif
    @if(session()->has('card_success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('card_success') }}</div>
    @endif

    <!-- Pestañas (ahora con Alpine) -->
    <div class="border-b border-gray-200 mb-6">
        <nav class="flex flex-wrap gap-2">
            <button @click="activeTab = 'info'" :class="activeTab === 'info' ? 'bg-amber-100 text-amber-700 border-b-2 border-amber-500' : 'text-gray-500 hover:text-gray-700'" class="py-2 px-4 text-sm font-medium rounded-t-lg transition">
                📝 Información personal
            </button>
            <button @click="activeTab = 'password'" :class="activeTab === 'password' ? 'bg-amber-100 text-amber-700 border-b-2 border-amber-500' : 'text-gray-500 hover:text-gray-700'" class="py-2 px-4 text-sm font-medium rounded-t-lg transition">
                🔒 Cambiar contraseña
            </button>
            <button @click="activeTab = 'addresses'" :class="activeTab === 'addresses' ? 'bg-amber-100 text-amber-700 border-b-2 border-amber-500' : 'text-gray-500 hover:text-gray-700'" class="py-2 px-4 text-sm font-medium rounded-t-lg transition">
                📦 Direcciones
            </button>
            <button @click="activeTab = 'cards'" :class="activeTab === 'cards' ? 'bg-amber-100 text-amber-700 border-b-2 border-amber-500' : 'text-gray-500 hover:text-gray-700'" class="py-2 px-4 text-sm font-medium rounded-t-lg transition">
                💳 Tarjetas
            </button>
        </nav>
    </div>

    <!-- Contenido de cada pestaña -->
    <div>
        <!-- Información personal -->
        <div x-show="activeTab === 'info'" x-cloak>
            <form wire:submit="updateProfile" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre completo</label>
                    <input type="text" wire:model="name" class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Correo electrónico</label>
                    <input type="email" wire:model="email" class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700 transition">Actualizar perfil</button>
            </form>
        </div>

        <!-- Cambiar contraseña -->
        <div x-show="activeTab === 'password'" x-cloak>
            <form wire:submit="updatePassword" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Contraseña actual</label>
                    <input type="password" wire:model="current_password" class="mt-1 w-full rounded-lg border-gray-300">
                    @error('current_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nueva contraseña</label>
                    <input type="password" wire:model="new_password" class="mt-1 w-full rounded-lg border-gray-300">
                    @error('new_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirmar nueva contraseña</label>
                    <input type="password" wire:model="new_password_confirmation" class="mt-1 w-full rounded-lg border-gray-300">
                </div>
                <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">Cambiar contraseña</button>
            </form>
        </div>

        <!-- Direcciones -->
        <div x-show="activeTab === 'addresses'" x-cloak>
            <div class="mb-6">
                <h3 class="font-semibold text-lg mb-3">Tus direcciones</h3>
                @foreach($addresses as $addr)
                    <div class="bg-white p-4 rounded-lg shadow-sm border mb-2 flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $addr->alias ?: 'Sin alias' }}</p>
                            <p class="text-sm text-gray-600">{{ $addr->street }} {{ $addr->number }}, {{ $addr->colony }}, {{ $addr->city }}, {{ $addr->state }} CP {{ $addr->zip_code }}</p>
                            @if($addr->is_default) <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Principal</span> @endif
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="editAddress({{ $addr->id }})" class="text-blue-600 text-sm">Editar</button>
                            <button wire:click="deleteAddress({{ $addr->id }})" class="text-red-600 text-sm" onclick="return confirm('¿Eliminar esta dirección?')">Eliminar</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <form wire:submit="saveAddress" class="border-t pt-4 space-y-3">
                <h4 class="font-medium">{{ $editingAddress ? 'Editar dirección' : 'Nueva dirección' }}</h4>
                <div class="grid grid-cols-2 gap-3">
                    <div><label>Alias (ej: Casa, Oficina)</label><input type="text" wire:model="alias" class="w-full border rounded px-3 py-2"></div>
                    <div><label>Calle</label><input type="text" wire:model="street" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Número</label><input type="text" wire:model="number" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Interior (opcional)</label><input type="text" wire:model="interior" class="w-full border rounded px-3 py-2"></div>
                    <div><label>Colonia</label><input type="text" wire:model="colony" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Ciudad</label><input type="text" wire:model="city" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Estado</label><input type="text" wire:model="state" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Código postal</label><input type="text" wire:model="zip_code" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Teléfono</label><input type="text" wire:model="phone" class="w-full border rounded px-3 py-2"></div>
                    <div class="col-span-2"><label><input type="checkbox" wire:model="is_default"> Establecer como dirección principal</label></div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded">{{ $editingAddress ? 'Actualizar' : 'Guardar' }} dirección</button>
                    @if($editingAddress)<button type="button" wire:click="resetAddressForm" class="bg-gray-300 px-4 py-2 rounded">Cancelar</button>@endif
                </div>
            </form>
        </div>

        <!-- Tarjetas de crédito -->
        <div x-show="activeTab === 'cards'" x-cloak>
            <div class="mb-6">
                <h3 class="font-semibold text-lg mb-3">Tus tarjetas</h3>
                @foreach($cards as $card)
                    <div class="bg-white p-4 rounded-lg shadow-sm border mb-2 flex justify-between items-center">
                        <div>
                            <p class="font-medium">{{ $card->card_holder }}</p>
                            <p class="text-sm text-gray-600">{{ $card->card_number }} - Expira {{ $card->expiry_month }}/{{ $card->expiry_year }}</p>
                            @if($card->is_default) <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Principal</span> @endif
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="editCard({{ $card->id }})" class="text-blue-600 text-sm">Editar</button>
                            <button wire:click="deleteCard({{ $card->id }})" class="text-red-600 text-sm" onclick="return confirm('¿Eliminar esta tarjeta?')">Eliminar</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <form wire:submit="saveCard" class="border-t pt-4 space-y-3">
                <h4 class="font-medium">{{ $editingCard ? 'Editar tarjeta' : 'Nueva tarjeta' }}</h4>
                <div class="grid grid-cols-2 gap-3">
                    <div><label>Nombre del titular</label><input type="text" wire:model="card_holder" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Número de tarjeta</label><input type="text" wire:model="card_number" maxlength="19" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Mes expiración (MM)</label><input type="text" wire:model="expiry_month" maxlength="2" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Año expiración (YYYY)</label><input type="text" wire:model="expiry_year" maxlength="4" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>CVV</label><input type="text" wire:model="cvv" maxlength="4" required class="w-full border rounded px-3 py-2"></div>
                    <div><label>Marca (Visa, Mastercard, etc.)</label><input type="text" wire:model="brand" class="w-full border rounded px-3 py-2"></div>
                    <div class="col-span-2"><label><input type="checkbox" wire:model="card_is_default"> Establecer como tarjeta principal</label></div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded">{{ $editingCard ? 'Actualizar' : 'Guardar' }} tarjeta</button>
                    @if($editingCard)<button type="button" wire:click="resetCardForm" class="bg-gray-300 px-4 py-2 rounded">Cancelar</button>@endif
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>