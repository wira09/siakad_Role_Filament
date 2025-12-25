<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Filament\Events\Auth\Registered;
use Spatie\Permission\Models\Role;

class AssignRoleOnRegistration
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        $user = $event->user;
        $role = request('role', 'siswa'); // ambil dari form
        if (in_array($role, ['guru', 'siswa'])) {
            $user->assignRole($role);
            $user->role = $role;
            $user->save();
        }
    }
}
