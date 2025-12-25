<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat role
        Role::firstOrCreate(['name' => 'guru']);
        Role::firstOrCreate(['name' => 'siswa']);

        // Permissions (opsional, bisa dikembangkan nanti)
        Permission::firstOrCreate(['name' => 'manage mata pelajaran']);
        Permission::firstOrCreate(['name' => 'manage nilai']);
        Permission::firstOrCreate(['name' => 'view nilai']);
    }
}
