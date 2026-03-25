<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\Ticket;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('view', function ($user, $ticket) {
            return $user->id === $ticket->user_id || 
                   $user->id === $ticket->agent_id || 
                   $user->isAdmin();
        });

        Gate::define('update', function ($user, $ticket) {
            return $user->id === $ticket->agent_id || 
                   $user->isAdmin();
        });

        Gate::define('delete', function ($user, $ticket) {
            return $user->isAdmin();
        });
    }
}
