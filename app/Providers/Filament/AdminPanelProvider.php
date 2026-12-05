<?php

namespace App\Providers\Filament;

use App\Filament\Pages\EditAccount;
use App\Filament\Pages\RegisterAccount;
use App\Http\Middleware\StoreLastUsedTenant;
use App\Models\Account;
use App\Models\Tag;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\App;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('/')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->tenant(Account::class)
            ->tenantRegistration(RegisterAccount::class)
            ->tenantProfile(EditAccount::class)
            ->tenantMiddleware([
                StoreLastUsedTenant::class
            ])
            ->resourceCreatePageRedirect('edit')
            ->favicon(asset('favicon.svg'));
    }

    public function boot(): void
    {
        if (App::runningInConsole()) return;
        foreach (Tag::all() as $tag) {
            if (!$tag->color) continue;
            FilamentColor::register([
                $tag->colorName => $tag->color,
            ]);
        }
    }
}
