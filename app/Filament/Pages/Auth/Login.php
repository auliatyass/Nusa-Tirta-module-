<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Validation\ValidationException;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;

class Login extends BaseLogin
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('username')
                    ->label('Username')
                    ->required()
                    ->autocomplete()
                    ->autofocus(),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->required(),
            ]);
    }

    public function authenticate(): ?LoginResponse
{
    $data = $this->form->getState();
    $user = \App\Models\User::where('username', $data['username'])->first();

    if (! $user || ! \Illuminate\Support\Facades\Hash::check($data['password'], $user->PASSWORD)) {
        throw ValidationException::withMessages([
            'data.username' => 'Username atau password salah.',
        ]);
    }

    $superAdminRoleId = 'ea24de80-4aff-11f1-98e6-d8d09008ad8a';
    $adminDesaRoleId  = 'c4f4c4b8-4c7c-11f1-903d-d8d09008ad8a';
    $kasirRoleId      = '8e41623b-4c89-11f1-903d-d8d09008ad8a';
    $petugasRoleId    = '8e417333-4c89-11f1-903d-d8d09008ad8a';
    $pelangganRoleId  = '35d64369-5340-11f1-9a3a-d8d09008ad8a';

    $redirectMap = [
        $adminDesaRoleId => '/desa',
        $kasirRoleId      => '/kasir',
        $petugasRoleId    => '/petugas',
        $pelangganRoleId  => '/pelanggan',
    ];

    if (isset($redirectMap[$user->role_id])) {
        \Illuminate\Support\Facades\Auth::login($user);
        session()->regenerate();
        $url = $redirectMap[$user->role_id];

        return new class($url) implements LoginResponse {
            public function __construct(private string $url) {}
            public function toResponse($request)
            {
                return redirect($this->url);
            }
        };
    }

    if ($user->role_id === $superAdminRoleId) {
        \Illuminate\Support\Facades\Auth::login($user);
        session()->regenerate();
        return app(LoginResponse::class);
    }

    throw ValidationException::withMessages([
        'data.username' => 'Role akun ini tidak dikenali.',
    ]);
}
}