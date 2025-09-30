<?php

namespace App\Http\Responses;

use Filament\Pages\Dashboard;
use Filament\Http\Responses\Auth\LoginResponse as BaseLoginResponse;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse extends BaseLoginResponse
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        // Redirect ke panel SD sebagai default
        return redirect()->to(Dashboard::getUrl(panel: 'admin'));
    }
}
