<?php

namespace App\Filament\Restaurant\Pages\Auth;

use App\Support\Turnstile;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    protected string $view = 'filament.restaurant.pages.auth.login';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
                Hidden::make('turnstile_response'),
                View::make('filament.components.turnstile-widget'),
            ]);
    }

    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();

        if (! Turnstile::verify($data['turnstile_response'] ?? null)) {
            $this->resetTurnstile();

            throw ValidationException::withMessages([
                'data.turnstile_response' => __('The security verification failed. Please try again.'),
            ]);
        }

        try {
            $response = parent::authenticate();
        } catch (ValidationException $exception) {
            $this->resetTurnstile();

            throw $exception;
        }

        if ($response === null) {
            $this->resetTurnstile();
        }

        return $response;
    }

    protected function resetTurnstile(): void
    {
        if (is_array($this->data)) {
            $this->data['turnstile_response'] = null;
        }

        $this->dispatch('turnstile-reset');
    }
}
