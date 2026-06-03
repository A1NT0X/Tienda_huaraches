<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Address;
use App\Models\CreditCard;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class Checkout extends Component
{
    public $cart = [];
    public $total = 0;

    public $addresses = [];
    public $selectedAddressId = null;
    public $showNewAddressForm = false;
    public $newAddress = [
        'street' => '', 'number' => '', 'colony' => '', 'city' => '',
        'state' => '', 'zip_code' => '', 'country' => 'México', 'phone' => ''
    ];

    public $cards = [];
    public $selectedCardId = null;
    public $showNewCardForm = false;
    public $newCard = [
        'card_holder' => '', 'card_number' => '', 'expiry_month' => '', 'expiry_year' => '', 'cvv' => ''
    ];

    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $this->cart = Session::get('carrito', []);
        $this->calculateTotal();
        $this->loadUserData();
    }

    protected function loadUserData()
    {
        $user = Auth::user();
        $this->addresses = Address::where('user_id', $user->id)->get();
        $this->cards = CreditCard::where('user_id', $user->id)->get();

        if ($this->addresses->isNotEmpty() && !$this->selectedAddressId) {
            $this->selectedAddressId = $this->addresses->first()->id;
        }
        if ($this->cards->isNotEmpty() && !$this->selectedCardId) {
            $this->selectedCardId = $this->cards->first()->id;
        }
    }

    public function calculateTotal()
    {
        $this->total = array_sum(array_map(function($item) {
            return $item['price'] * $item['cantidad'];
        }, $this->cart));
    }

    public function toggleAddressForm()
    {
        $this->showNewAddressForm = !$this->showNewAddressForm;
    }

    public function toggleCardForm()
    {
        $this->showNewCardForm = !$this->showNewCardForm;
    }

    public function saveNewAddress()
    {
        $this->validate([
            'newAddress.street' => 'required|string',
            'newAddress.number' => 'required|string',
            'newAddress.colony' => 'required|string',
            'newAddress.city' => 'required|string',
            'newAddress.state' => 'required|string',
            'newAddress.zip_code' => 'required|string',
            'newAddress.country' => 'nullable|string',
            'newAddress.phone' => 'nullable|string',
        ]);

        try {
            Auth::user()->addresses()->create($this->newAddress);
            $this->loadUserData();
            $this->showNewAddressForm = false;
            $this->newAddress = [
                'street' => '', 'number' => '', 'colony' => '', 'city' => '',
                'state' => '', 'zip_code' => '', 'country' => 'México', 'phone' => ''
            ];
            session()->flash('success', 'Dirección agregada correctamente.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar dirección: ' . $e->getMessage());
        }
    }

    public function saveNewCard()
    {
        $this->validate([
            'newCard.card_holder' => 'required|string',
            'newCard.card_number' => 'required|string|size:16',
            'newCard.expiry_month' => 'required|string|size:2',
            'newCard.expiry_year' => 'required|string|size:4',
            'newCard.cvv' => 'required|string|size:3',
        ]);

        try {
            $maskedNumber = '**** **** **** ' . substr($this->newCard['card_number'], -4);
            Auth::user()->creditCards()->create([
                'card_holder' => $this->newCard['card_holder'],
                'card_number' => $maskedNumber,
                'expiry_month' => $this->newCard['expiry_month'],
                'expiry_year' => $this->newCard['expiry_year'],
                'cvv' => $this->newCard['cvv'],
            ]);
            $this->loadUserData();
            $this->showNewCardForm = false;
            $this->newCard = ['card_holder' => '', 'card_number' => '', 'expiry_month' => '', 'expiry_year' => '', 'cvv' => ''];
            session()->flash('success', 'Tarjeta agregada correctamente.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al guardar tarjeta: ' . $e->getMessage());
        }
    }

    public function placeOrder()
    {
        $this->validate([
            'selectedAddressId' => 'required|exists:addresses,id',
            'selectedCardId' => 'required|exists:credit_cards,id',
        ]);

        if (empty($this->cart)) {
            session()->flash('error', 'El carrito está vacío.');
            return;
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => $this->total,
                'status' => 'pending',
            ]);

            foreach ($this->cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['cantidad'],
                    'price' => $item['price'],
                ]);

                $product = \App\Models\Product::find($item['id']);
                if ($product) {
                    $product->decrement('stock', $item['cantidad']);
                }
            }

            Session::forget('carrito');
            DB::commit();
            return redirect()->route('order.success', $order->id);
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Error al procesar el pedido: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}