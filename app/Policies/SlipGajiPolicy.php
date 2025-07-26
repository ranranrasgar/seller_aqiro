<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Auth\Access\Response;
use Illuminate\Auth\Access\HandlesAuthorization;

class SlipGajiPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('view_any_slip_gaji');
    }

    public function view(User $user, Karyawan $karyawan): bool
    {
        return $user->can('view_slip_gaji');
    }

    public function create(User $user): bool
    {
        return $user->can('create_slip_gaji');
    }

    public function update(User $user, Karyawan $karyawan): bool
    {
        return $user->can('update_slip_gaji');
    }

    public function delete(User $user, Karyawan $karyawan): bool
    {
        return $user->can('delete_slip_gaji');
    }
}
