<?php

namespace Agroezinger\FilamentShieldEnhanced\Tests\Fixtures;

use Illuminate\Foundation\Auth\User;
use Spatie\Permission\Traits\HasRoles;

class CatalogueUser extends User
{
    use HasRoles;

    protected $table = 'users';

    protected string $guard_name = 'web';
}
