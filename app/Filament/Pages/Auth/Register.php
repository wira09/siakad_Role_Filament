<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\Select;
use Filament\Pages\Auth\Register as BaseRegister;
use Filament\Forms\Form;

class Register extends BaseRegister
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                Select::make('role')
                    ->options([
                        'guru' => 'Guru',
                        'siswa' => 'Siswa',
                    ])
                    ->default('siswa')
                    ->required(),
            ])
            ->statePath('data');
    }
}
