<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;

class MakeAdmin extends Command
{
    protected $signature = 'user:make-admin {email}';
    protected $description = 'Asigna el rol admin a un usuario por su email';

    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("Usuario con email {$email} no encontrado.");
            return 1;
        }

        // Asegurar que el rol admin existe
        Role::firstOrCreate(['name' => 'admin']);

        $user->assignRole('admin');
        $this->info("✅ Usuario {$email} ahora es administrador.");
        return 0;
    }
}