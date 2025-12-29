<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'user']);

        // تحديث users القدام تلقائياً بعد إنشاء roles
        $userRole = Role::where('name', 'user')->first();
        \App\Models\User::whereNull('role_id')->update(['role_id' => $userRole->id]);
    }
}
