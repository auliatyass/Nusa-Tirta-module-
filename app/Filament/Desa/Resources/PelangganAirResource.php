<?php

namespace App\Filament\Desa\Resources;

use App\Filament\Desa\Resources\PelangganAirResource\Pages;
use App\Models\PelangganAir;
use App\Models\Warga;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PelangganAirResource extends Resource
{
    protected static ?string $model = PelangganAir::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Pelanggan Air';
    protected static ?string $pluralModelLabel = 'Pelanggan Air';
    protected static ?string $modelLabel = 'Pelanggan Air';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 3;



    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', Auth::user()->tenant_id);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_warga')
                    ->label('Nama Warga')
                    ->options(fn () => Warga::where('tenant_id', Auth::user()->tenant_id)
                        ->pluck('nama_lengkap', 'id')->toArray())
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('nomor_pelanggan')
                    ->label('Nomor Pelanggan')
                    ->disabled()
                    ->dehydrated()
                    ->placeholder('Otomatis dibuat'),

                Forms\Components\Select::make('STATUS')
                    ->label('Status')
                    ->options([
                        'aktif'    => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                    ])
                    ->default('aktif')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        $tenantId      = Auth::user()->tenant_id;
        $kasirRoleId   = '8e41623b-4c89-11f1-903d-d8d09008ad8a';
        $petugasRoleId = '8e417333-4c89-11f1-903d-d8d09008ad8a';

        $kasirUser   = User::where('tenant_id', $tenantId)->where('role_id', $kasirRoleId)->first();
        $petugasUser = User::where('tenant_id', $tenantId)->where('role_id', $petugasRoleId)->first();

        return $table
            ->columns([
                TextColumn::make('warga.nama_lengkap')
                    ->label('Nama Warga')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(function ($state, PelangganAir $record) use ($kasirUser, $petugasUser) {
                        $badges = '';
                        if ($kasirUser && $kasirUser->id_warga === $record->id_warga)  {
                            $badges .= ' <span style="background: #dcfce7; color: #16a34a; font-size: 11px; padding: 2px 8px; border-radius: 999px; font-weight: 600;">💰 Kasir</span>';
                        }
                        if ($petugasUser && $petugasUser->id_warga === $record->id_warga) {
                            $badges .= ' <span style="background: #fef3c7; color: #d97706; font-size: 11px; padding: 2px 8px; border-radius: 999px; font-weight: 600;">🔧 Petugas</span>';
                        }
                        return $state . ' ' . $badges;
                    })
                    ->html(),

                TextColumn::make('nomor_pelanggan')
                    ->label('Nomor Pelanggan')
                    ->searchable(),

                TextColumn::make('STATUS')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif'    => 'success',
                        'nonaktif' => 'danger',
                        default    => 'gray',
                    }),
            ])
            ->filters([])
            ->actions([
                Action::make('jadikan_kasir')
                    ->label('Jadikan Kasir')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Jadikan Kasir')
                    ->modalDescription('Apakah yakin ingin menjadikan pelanggan ini sebagai kasir?')
                    ->action(function (PelangganAir $record) {
                        $tenantId    = Auth::user()->tenant_id;
                        $kasirRoleId = '8e41623b-4c89-11f1-903d-d8d09008ad8a';

                        // Hapus kasir lama
                        User::where('tenant_id', $tenantId)
                            ->where('role_id', $kasirRoleId)
                            ->update(['role_id' => '35d64369-5340-11f1-9a3a-d8d09008ad8a']);

                        // Update role pelanggan ini jadi kasir
                        // Ambil nama desa
$tenant = \App\Models\Tenant::find($tenantId);
$namaDesa = \Illuminate\Support\Str::slug($tenant->NAME ?? 'desa', '_');

// Update role dan username pelanggan ini jadi kasir
User::where('tenant_id', $tenantId)
    ->where('id_warga', $record->id_warga)
    ->update([
        'role_id'  => $kasirRoleId,
        'username' => 'kasir_' . $namaDesa,
    ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Berhasil dijadikan kasir')
                            ->success()
                            ->duration(3000)
                            ->send();
                    }),

                Action::make('jadikan_petugas')
                    ->label('Jadikan Petugas Lapangan')
                    ->icon('heroicon-o-map')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Jadikan Petugas Lapangan')
                    ->modalDescription('Apakah yakin ingin menjadikan pelanggan ini sebagai petugas lapangan?')
                    ->action(function (PelangganAir $record) {
                        $tenantId      = Auth::user()->tenant_id;
                        $petugasRoleId = '8e417333-4c89-11f1-903d-d8d09008ad8a';

                        // Hapus petugas lama
                        User::where('tenant_id', $tenantId)
                            ->where('role_id', $petugasRoleId)
                            ->update(['role_id' => '35d64369-5340-11f1-9a3a-d8d09008ad8a']);

                        // Update role pelanggan ini jadi petugas
                        // Ambil nama desa
$tenant = \App\Models\Tenant::find($tenantId);
$namaDesa = \Illuminate\Support\Str::slug($tenant->NAME ?? 'desa', '_');

// Update role dan username pelanggan ini jadi petugas
User::where('tenant_id', $tenantId)
    ->where('id_warga', $record->id_warga)
    ->update([
        'role_id'  => $petugasRoleId,
        'username' => 'petugas_' . $namaDesa,
    ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Berhasil dijadikan petugas lapangan')
                            ->success()
                            ->duration(3000)
                            ->send();
                    }),
Action::make('lihat_akun')
    ->label('🔑 Akun')
    ->color('gray')
    ->modalHeading('Informasi Akun Pelanggan')
    ->modalSubmitActionLabel('Reset Password')
    ->modalCancelActionLabel('Tutup')
    ->form(function (PelangganAir $record) {
        $user = User::where('tenant_id', Auth::user()->tenant_id)
            ->where('id_warga', $record->id_warga)
            ->first();
        return [
            Forms\Components\TextInput::make('username')
                ->label('Username')
                ->default($user?->username ?? '-')
                ->disabled(),
            Forms\Components\TextInput::make('password_plain')
                ->label('Password Baru')
                ->placeholder('Kosongkan jika tidak ingin mengubah')
                ->helperText('Isi password baru untuk mereset password pelanggan ini.'),
        ];
    })
    ->action(function (PelangganAir $record, array $data) {
        if (!empty($data['password_plain'])) {
            User::where('tenant_id', Auth::user()->tenant_id)
                ->where('id_warga', $record->id_warga)
                ->update([
                    'password'       => Hash::make($data['password_plain']),
                    'password_plain' => $data['password_plain'],
                ]);

            \Filament\Notifications\Notification::make()
                ->title('✅ Password berhasil direset')
                ->success()
                ->duration(3000)
                ->send();
        }
    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPelangganAirs::route('/'),
            'create' => Pages\CreatePelangganAir::route('/create'),
            'edit'   => Pages\EditPelangganAir::route('/{record}/edit'),
        ];
    }
}