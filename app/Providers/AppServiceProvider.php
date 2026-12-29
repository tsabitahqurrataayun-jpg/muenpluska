<?php

namespace App\Providers;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Warna panel pengelola dibuat sama dengan web utama: biru muda & putih
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn () => '<style>
                .fi-body { background: #eef6fc !important; }
                .fi-topbar, .fi-sidebar { background: #ffffff !important; }
                .fi-sidebar { border-right: 1px solid #d8e4f0 !important; }
                .fi-topbar { border-bottom: 1px solid #d8e4f0 !important; }
                .fi-section, .fi-ta, .fi-wi-stats-overview-stat { background: #ffffff !important; border-color: #d8e4f0 !important; }
              </style>'
        );
    }
}
