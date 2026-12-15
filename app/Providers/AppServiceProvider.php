<?php

namespace App\Providers;

use App\Models\Record;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Só o administrador (campo "type" = Admin) gere a plataforma:
        // CRUD de utilizadores, equipamentos, reservas e records.
        Gate::define('manage-platform', function (User $user) {
            return $user->isAdmin();
        });

        // Uma reserva só pode ser vista pelo administrador ou pelo próprio cliente.
        Gate::define('view-reservation', function (User $user, Reservation $reservation) {
            return $user->isAdmin() || $reservation->user_id === $user->id;
        });

        // Um record só pode ser visto pelo administrador ou pelo dono da reserva.
        Gate::define('view-record', function (User $user, Record $record) {
            return $user->isAdmin() || $record->reservation->user_id === $user->id;
        });
    }
}
