<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Absensi;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Auth\Access\HandlesAuthorization;

class RekapKehadiranPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view_rekap::kehadiran');
    }

    public function view(User $user): bool
    {
        return $user->can('view_rekap::kehadiran');
    }

    public function create(User $user): bool
    {
        return $user->can('create_rekap::kehadiran');
    }

    public function update(User $user): bool
    {
        return $user->can('edit_rekap::kehadiran');
    }

    public function delete(User $user): bool
    {
        return $user->can('delete_rekap::kehadiran');
    }
}
