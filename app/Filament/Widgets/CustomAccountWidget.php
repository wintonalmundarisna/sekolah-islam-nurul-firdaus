<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class CustomAccountWidget extends Widget
{
    protected static string $view = 'filament.widgets.custom-account-widget';

    protected int | string | array $columnSpan = 'full';

    public function getUser()
    {
        return Auth::user();
    }

    protected function getLogoutFormAction(): string
    {
        // Wajib POST ke route logout bawaan Filament
        return route('filament.admin.auth.logout');
    }
}
