<?php
namespace App\Providers\Filament;

use App\Http\Middleware\ClearwavePanelLanguage;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $clearwavePanel): Panel
    {
        return $clearwavePanel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()

            ->brandName('Clearwave Control Center')
            ->favicon(asset('favicon.svg'))
            ->font('Outfit')
            ->defaultThemeMode(ThemeMode::Dark)

            ->colors([
                'primary' => '#1A7A6E',
                'success' => '#2A9D8F',
                'info' => Color::Sky,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
            ])

            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): string => '
                    <style>
                        .fi-simple-main .fi-btn[type="submit"] {
                            background-color: #1A7A6E !important;
                            color: #FFFFFF !important;
                        }

                        .fi-simple-main .fi-btn[type="submit"]:hover {
                            background-color: #146258 !important;
                        }
                    </style>
                '
            )

            ->renderHook(
                PanelsRenderHook::TOPBAR_END,
                fn (): string => view(
                    'filament.components.clearwave-language'
                )->render()
            )

            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\Filament\Resources'
            )

            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\Filament\Pages'
            )

            ->pages([
                Dashboard::class,
            ])

            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\Filament\Widgets'
            )

            ->widgets([
                AccountWidget::class,
            ])

            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ClearwavePanelLanguage::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])

            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
