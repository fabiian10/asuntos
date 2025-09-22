<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Juicio;
use App\Models\Fecha;
use App\Models\Bitacora;
use App\Models\Documento;
use App\Models\Oficio;
use App\Observers\JuicioObserver;
use App\Observers\OficioObserver;
use App\Observers\FechaObserver;
use App\Policies\UserPolicy;
use App\Policies\JuicioPolicy;
use App\Policies\FechaPolicy;
use Illuminate\Support\Facades\Gate;
use App\Livewire\DragDropList;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use App\Policies\RolePolicy;
use App\Policies\PermissionPolicy;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Livewire\Livewire;
use Illuminate\Database\Eloquent\Model;
use Saade\FilamentFullCalendar\FilamentFullCalendarPlugin;
use Filament\Support\Facades\Filament;
use Filament\View\PanelsRenderHook;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        FilamentView::registerRenderHook(
            'panels::topbar.start',
            fn (): string => Blade::render('
                <div class="ml-4">
                    <img src="{{ asset("images/AsuntosInternos.png") }}" alt="Logo" class="h-8">
                </div>
                <div class="flex items-center space-x-4">
                    <a href="#" class="text-amber-950 hover:text-primary-600 font-bold">
                        UNIDAD DE ASUNTOS INTERNOS
                    </a>                    
                </div>'
            )
        );

        FilamentView::registerRenderHook(
            'panels::footer',
            fn (): string => Blade::render('<div class="flex justify-center text-sm text-gray-500">
            <p>&copy; {{ date("Y") }} Secretaría de Seguridad Pública | Subdirección de Soporte Técnico e Informática</p>
        </div>')
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        FilamentView::registerRenderHook(
            'panels::head.end',
            fn (): string => '<meta name="csrf-token" content="' . csrf_token() . '">'
        );

        \Filament\Facades\Filament::serving(function () {
            \Filament\Facades\Filament::registerRenderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '
                    <style>
                        .fi-body::before {
                            content: "";
                            position: fixed;
                            top: 50%;
                            left: 50%;
                            transform: translate(-50%, -50%);
                            background-image: url("/images/AsuntosInternos.png");
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: 550px 600px;
                            opacity: 0.2;
                            width: 100%;
                            height: 100%;
                            z-index: -1;
                            pointer-events: none;
                        }
                    </style>
                '
            );
        });

	// Forzar HTTPS en produccion
        if ($this->app->environment('production')) {
            //URL::forceScheme('https');

            // Configurar sesión para que las cookies sean seguras y con dominio correcto
            config([
                'session.secure' => true,
                'session.domain' => 'asuntos_internos.sspmichoacan.gob.mx',
                'session.same_site' => 'lax',
            ]);
        }

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);
        Gate::policy(Juicio::class, JuicioPolicy::class);        
        Gate::policy(Fecha::class, FechaPolicy::class);

        Livewire::component('drag-drop-list', DragDropList::class);

        Juicio::observe(JuicioObserver::class);
        Fecha::observe(FechaObserver::class);        
        Oficio::observe(OficioObserver::class);        
        
        Model::unguard();        
    }
}
