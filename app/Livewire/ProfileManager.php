<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Address;
use App\Models\CreditCard;

class ProfileManager extends Component
{
    // Datos del usuario
    public $name, $email, $current_password, $new_password, $new_password_confirmation;

    public $activeTab = 'info';

    // Dirección
    public $address_id, $alias, $street, $number, $interior, $colony, $city, $state, $zip_code, $phone, $is_default = false;
    public $editingAddress = false;

    // Tarjeta de crédito
    public $card_id, $card_holder, $card_number, $expiry_month, $expiry_year, $cvv, $brand, $card_is_default = false;
    public $editingCard = false;

    // Reglas para el perfil (se obtienen dinámicamente)
    protected function getProfileRules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ];
    }

    protected $addressRules = [
        'alias' => 'nullable|string|max:50',
        'street' => 'required|string|max:255',
        'number' => 'required|string|max:20',
        'interior' => 'nullable|string|max:20',
        'colony' => 'required|string|max:100',
        'city' => 'required|string|max:100',
        'state' => 'required|string|max:100',
        'zip_code' => 'required|string|max:10',
        'phone' => 'nullable|string|max:20',
    ];

    protected $cardRules = [
        'card_holder' => 'required|string|max:255',
        'card_number' => 'required|string|max:19',
        'expiry_month' => 'required|string|size:2',
        'expiry_year' => 'required|string|size:4',
        'cvv' => 'required|string|max:4',
        'brand' => 'nullable|string|max:50',
    ];

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile()
    {
        $this->validate($this->getProfileRules());
        
        $user = Auth::user();
        $user->name = $this->name;
        $user->email = $this->email;
        $user->save();

        session()->flash('profile_success', 'Perfil actualizado correctamente.');
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        if (!Hash::check($this->current_password, $user->password)) {
            session()->flash('password_error', 'La contraseña actual no es correcta.');
            return;
        }

        $user->password = Hash::make($this->new_password);
        $user->save();

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        session()->flash('password_success', 'Contraseña actualizada correctamente.');
    }

    // Direcciones
    public function saveAddress()
    {
        $this->validate($this->addressRules);
        
        if ($this->is_default) {
            Address::where('user_id', Auth::id())->update(['is_default' => false]);
        }

        if ($this->editingAddress && $this->address_id) {
            $address = Address::findOrFail($this->address_id);
            $address->update($this->getAddressData());
            session()->flash('address_success', 'Dirección actualizada.');
        } else {
            Address::create(array_merge($this->getAddressData(), ['user_id' => Auth::id()]));
            session()->flash('address_success', 'Dirección agregada.');
        }
        
        $this->resetAddressForm();
        $this->dispatch('address-updated');
    }

    public function editAddress($id)
    {
        $address = Address::findOrFail($id);
        $this->address_id = $address->id;
        $this->alias = $address->alias;
        $this->street = $address->street;
        $this->number = $address->number;
        $this->interior = $address->interior;
        $this->colony = $address->colony;
        $this->city = $address->city;
        $this->state = $address->state;
        $this->zip_code = $address->zip_code;
        $this->phone = $address->phone;
        $this->is_default = $address->is_default;
        $this->editingAddress = true;
    }

    public function deleteAddress($id)
    {
        Address::findOrFail($id)->delete();
        session()->flash('address_success', 'Dirección eliminada.');
    }

    public function resetAddressForm()
    {
        $this->reset(['address_id', 'alias', 'street', 'number', 'interior', 'colony', 'city', 'state', 'zip_code', 'phone', 'is_default', 'editingAddress']);
    }

    private function getAddressData()
    {
        return [
            'alias' => $this->alias,
            'street' => $this->street,
            'number' => $this->number,
            'interior' => $this->interior,
            'colony' => $this->colony,
            'city' => $this->city,
            'state' => $this->state,
            'zip_code' => $this->zip_code,
            'phone' => $this->phone,
            'is_default' => $this->is_default,
        ];
    }

    // Tarjetas de crédito
    public function saveCard()
    {
        $this->validate($this->cardRules);
        
        $maskedNumber = '**** **** **** ' . substr($this->card_number, -4);
        
        if ($this->card_is_default) {
            CreditCard::where('user_id', Auth::id())->update(['is_default' => false]);
        }

        if ($this->editingCard && $this->card_id) {
            $card = CreditCard::findOrFail($this->card_id);
            $card->update([
                'card_holder' => $this->card_holder,
                'card_number' => $maskedNumber,
                'expiry_month' => $this->expiry_month,
                'expiry_year' => $this->expiry_year,
                'brand' => $this->brand,
                'is_default' => $this->card_is_default,
            ]);
            session()->flash('card_success', 'Tarjeta actualizada.');
        } else {
            CreditCard::create([
                'user_id' => Auth::id(),
                'card_holder' => $this->card_holder,
                'card_number' => $maskedNumber,
                'expiry_month' => $this->expiry_month,
                'expiry_year' => $this->expiry_year,
                'cvv' => $this->cvv, // En producción NO almacenar CVV
                'brand' => $this->brand,
                'is_default' => $this->card_is_default,
            ]);
            session()->flash('card_success', 'Tarjeta agregada.');
        }
        
        $this->resetCardForm();
        $this->dispatch('card-updated');
    }

    public function editCard($id)
    {
        $card = CreditCard::findOrFail($id);
        $this->card_id = $card->id;
        $this->card_holder = $card->card_holder;
        $this->card_number = '';
        $this->expiry_month = $card->expiry_month;
        $this->expiry_year = $card->expiry_year;
        $this->brand = $card->brand;
        $this->card_is_default = $card->is_default;
        $this->editingCard = true;
    }

    public function deleteCard($id)
    {
        CreditCard::findOrFail($id)->delete();
        session()->flash('card_success', 'Tarjeta eliminada.');
    }

    public function resetCardForm()
    {
        $this->reset(['card_id', 'card_holder', 'card_number', 'expiry_month', 'expiry_year', 'cvv', 'brand', 'card_is_default', 'editingCard']);
    }
    public function setActiveTab($tab)
{
    $this->activeTab = $tab;
}

    public function render()
    {
        $addresses = Address::where('user_id', Auth::id())->get();
        $cards = CreditCard::where('user_id', Auth::id())->get();
        
        return view('livewire.profile-manager', compact('addresses', 'cards'));
    }
}