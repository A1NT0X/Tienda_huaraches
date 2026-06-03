<div>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold">Usuarios</h3>
            <input type="text" wire:model.live="search" placeholder="Buscar..." class="border rounded px-3 py-1">
        </div>

        @if(session()->has('message'))
            <div class="bg-green-100 p-2 rounded mb-4">{{ session('message') }}</div>
        @endif
        @if(session()->has('error'))
            <div class="bg-red-100 p-2 rounded mb-4">{{ session('error') }}</div>
        @endif

        <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}" class="mb-6 p-4 border rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" wire:model="name" placeholder="Nombre" class="border rounded p-2">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                <input type="email" wire:model="email" placeholder="Email" class="border rounded p-2">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                @if(!$isEditMode)
                    <input type="password" wire:model="password" placeholder="Contraseña" class="border rounded p-2">
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                @endif
                <select wire:model="selectedRole" class="border rounded p-2">
                    <option value="">Sin rol</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mt-4">
                <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded">{{ $isEditMode ? 'Actualizar' : 'Crear' }}</button>
                @if($isEditMode)
                    <button type="button" wire:click="resetInput" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">Cancelar</button>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="border-b">
                        <th class="py-2 text-left">ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="border-b">
                        <td class="py-2">{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roles->first()?->name ?? 'Sin rol' }}</td>
                        <td class="flex space-x-2">
                            <button wire:click="edit({{ $user->id }})" class="text-blue-600">Editar</button>
                            <button wire:click="viewAddresses({{ $user->id }})" class="text-green-600">Direcciones</button>
                            <button wire:click="viewCards({{ $user->id }})" class="text-purple-600">Tarjetas</button>
                            <button wire:click="delete({{ $user->id }})" onclick="confirm('¿Eliminar?')||event.stopImmediatePropagation()" class="text-red-600">Eliminar</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>

    <!-- Modal direcciones -->
    @if($showAddresses && $selectedUserId)
        @php $user = App\Models\User::find($selectedUserId); @endphp
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" wire:click.self="closeModal">
            <div class="bg-white rounded-xl p-6 max-w-lg w-full">
                <h3 class="text-xl font-bold mb-4">Direcciones de {{ $user->name }}</h3>
                @forelse($user->addresses as $addr)
                    <div class="border-b py-2">{{ $addr->street }} {{ $addr->number }}, {{ $addr->colony }}, {{ $addr->city }}, {{ $addr->state }} CP {{ $addr->zip_code }}</div>
                @empty
                    <p>No hay direcciones registradas.</p>
                @endforelse
                <button wire:click="closeModal" class="mt-4 bg-gray-500 text-white px-4 py-2 rounded">Cerrar</button>
            </div>
        </div>
    @endif

    <!-- Modal tarjetas -->
    @if($showCards && $selectedUserId)
        @php $user = App\Models\User::find($selectedUserId); @endphp
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" wire:click.self="closeModal">
            <div class="bg-white rounded-xl p-6 max-w-lg w-full">
                <h3 class="text-xl font-bold mb-4">Tarjetas de {{ $user->name }}</h3>
                @forelse($user->creditCards as $card)
                    <div class="border-b py-2">{{ $card->card_holder }} - {{ $card->card_number }} (Expira {{ $card->expiry_month }}/{{ $card->expiry_year }})</div>
                @empty
                    <p>No hay tarjetas registradas.</p>
                @endforelse
                <button wire:click="closeModal" class="mt-4 bg-gray-500 text-white px-4 py-2 rounded">Cerrar</button>
            </div>
        </div>
    @endif
</div>