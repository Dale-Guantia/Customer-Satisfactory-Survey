<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Actions\Action;

class Login extends BaseLogin
{
    public function registerAction(): Action
    {
        return Action::make('register')
            ->link()
            ->label('Go to Customer Satisfaction Survey Form')
            ->url(route('survey.form'));
    }
}
