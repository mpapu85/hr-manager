<?php

namespace App\Providers;

use App\Models\OdgovornoLice;
use App\Models\Zahtev;
use App\Policies\OdgovornoLicePolicy;
use App\Policies\ZahtevPolicy;
use App\Policies\RadnikPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Radnik::class => RadnikPolicy::class,
        Zahtev::class => ZahtevPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('manage-users', 'App\Policies\RadnikPolicy@manageUsers');
        Gate::define('manage-admins', 'App\Policies\RadnikPolicy@manageAdmins');
        Gate::define('manage-menadzers', 'App\Policies\RadnikPolicy@manageMenazders');
        Gate::define('manage-radnici', 'App\Policies\RadnikPolicy@manageRadnici');

        Gate::define('zahtev-viewAny', [ZahtevPolicy::class, 'viewAny']);
    }
}
