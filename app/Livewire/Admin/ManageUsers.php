<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class ManageUsers extends Component
{
    use WithPagination;

    public $search = '';
    public $userId, $name, $email, $password, $selectedRole;
    public $isEditMode = false;
    public $showAddresses = false;
    public $showCards = false;
    public $selectedUserId = null;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function resetInput()
    {
        $this->userId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->selectedRole = '';
        $this->isEditMode = false;
        $this->resetValidation();
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->selectedRole = $user->roles->first()?->name;
        $this->isEditMode = true;
        $this->password = '';
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->userId,
        ]);
        $user = User::findOrFail($this->userId);
        $user->update(['name' => $this->name, 'email' => $this->email]);
        if ($this->selectedRole) {
            $user->syncRoles($this->selectedRole);
        }
        session()->flash('message', 'Usuario actualizado.');
        $this->resetInput();
    }

    public function store()
    {
        $this->validate();
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);
        if ($this->selectedRole) {
            $user->assignRole($this->selectedRole);
        }
        session()->flash('message', 'Usuario creado.');
        $this->resetInput();
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);
        if ($user->hasRole('admin')) {
            session()->flash('error', 'No puedes eliminar un administrador.');
            return;
        }
        $user->delete();
        session()->flash('message', 'Usuario eliminado.');
    }

    public function viewAddresses($id)
    {
        $this->selectedUserId = $id;
        $this->showAddresses = true;
        $this->showCards = false;
    }

    public function viewCards($id)
    {
        $this->selectedUserId = $id;
        $this->showCards = true;
        $this->showAddresses = false;
    }

    public function closeModal()
    {
        $this->showAddresses = false;
        $this->showCards = false;
        $this->selectedUserId = null;
    }

    public function render()
    {
        $users = User::where('name', 'like', '%'.$this->search.'%')
                     ->orWhere('email', 'like', '%'.$this->search.'%')
                     ->paginate(10);
        $roles = Role::all();
        return view('livewire.admin.manage-users', compact('users', 'roles'));
    }
}