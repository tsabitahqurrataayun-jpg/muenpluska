<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    protected static string $view = 'filament.auth.login';

    public function mount(): void
    {
        // Login admin selalu lewat halaman /login (desain asli)
        $this->redirect(route('login'), navigate: false);
    }
}
