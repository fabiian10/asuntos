<?php

namespace App\Providers\Filament;

use App\Filament\Resources\SolicitudResource\Widgets\TablaSolicitudes as WidgetsTablaSolicitudes;
use App\Filament\Widgets\TablaSolicitudes;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Rmsramos\Activitylog\ActivitylogPlugin;
use Althinect\FilamentSpatieRolesPermissions\FilamentSpatieRolesPermissionsPlugin;
use App\Filament\Auth\CustomLogin;
use Jeffgreco13\FilamentBreezy\BreezyCore;
use Swis\Filament\Backgrounds\FilamentBackgroundsPlugin;
use Swis\Filament\Backgrounds\ImageProviders\MyImages;
use Filament\Notifications\Livewire\DatabaseNotifications;
use App\Filament\Widgets\CalendarWidget;
use Saade\FilamentFullCalendar\FilamentFullCalendarPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        //URL::forceScheme('http');
        return $panel
            ->default()
            ->id('asuntos_internos')
            ->path('asuntos_internos')
            ->login() //CustomLogin::class
            ->colors([
                'primary' => '#971168',
            ])
            ->font('roboto')
            ->favicon('images/logo-color.png')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,                
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                CalendarWidget::class,                                         
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->plugins([
                //ActivitylogPlugin::make(),
                FilamentSpatieRolesPermissionsPlugin::make(),
                FilamentBackgroundsPlugin::make()
                    ->imageProvider(
                        MyImages::make()
                            ->directory('images/backgrounds')
                    ),
                BreezyCore::make()
                    ->myProfile()
                    ->enableTwoFactorAuthentication(
                    force: false,
                    ),
                FilamentFullCalendarPlugin::make()
                    ->selectable()
                    ->editable()
                //     ->config([
                //         'header' => [
                //             'left' => 'prev,next today',
                //             'center' => 'title',
                //                 'right' => 'dayGridMonth,dayGridWeek,dayGridDay',
                //             ],
                //             'defaultView' => 'dayGridMonth',
                //             'navLinks' => true,
                //             'editable' => true,
                //             'eventLimit' => true,
                //             'dayMaxEvents' => true,
                //             'events' => [
                //                 'url' => '/juicios/events',
                //             ],
                //         ]),                                                              
            ])
                ->databaseNotifications()
                ->databaseNotificationsPolling('10s')
            ;  
    }
}
