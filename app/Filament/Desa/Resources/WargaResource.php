<?php

namespace App\Filament\Desa\Resources;

use App\Filament\Desa\Resources\WargaResource\Pages;
use App\Models\Warga;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;

class WargaResource extends Resource
{
    protected static ?string $model = Warga::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Data Warga';
    protected static ?string $pluralModelLabel = 'Data Warga';
    protected static ?string $modelLabel = 'Warga';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationGroup = 'Manajemen';
	
public static function shouldRegisterNavigation(): bool
{
    $user = \Illuminate\Support\Facades\Auth::user();
    if (!$user) return false;
    return \App\Models\MenuPermission::isAllowed($user->role_id, 'data_warga', $user->tenant_id);
}

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', Auth::user()->tenant_id);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('alamat')
                    ->label('Alamat')
                    ->maxLength(255)
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('nik_enkripsi')
                    ->label('NIK')
                    ->required()
                    ->maxLength(100),

                Forms\Components\TextInput::make('no_kk_enkripsi')
                    ->label('No. KK')
                    ->required()
                    ->maxLength(100),

                Forms\Components\TextInput::make('tempat_lahir')
                    ->label('Tempat Lahir')
                    ->maxLength(100),

                Forms\Components\DatePicker::make('tgl_lahir')
                    ->label('Tanggal Lahir'),

                Forms\Components\Select::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ])
                    ->required(),

                Forms\Components\Select::make('agama')
                    ->label('Agama')
                    ->options([
                        'Islam'    => 'Islam',
                        'Kristen'  => 'Kristen',
                        'Katolik'  => 'Katolik',
                        'Hindu'    => 'Hindu',
                        'Buddha'   => 'Buddha',
                        'Konghucu' => 'Konghucu',
                    ]),

                Forms\Components\Select::make('status_nikah')
                    ->label('Status Pernikahan')
                    ->options([
                        'Belum Menikah' => 'Belum Menikah',
                        'Menikah'       => 'Menikah',
                        'Cerai Hidup'   => 'Cerai Hidup',
                        'Cerai Mati'    => 'Cerai Mati',
                    ]),

                Forms\Components\TextInput::make('pekerjaan')
                    ->label('Pekerjaan')
                    ->maxLength(100),

                Forms\Components\TextInput::make('telepon')
                    ->label('Telepon')
                    ->maxLength(20),

                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->maxLength(150),

                Forms\Components\Toggle::make('aktif')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin'),

                TextColumn::make('alamat')
                    ->label('Alamat')
                    ->searchable()
                    ->limit(30),

                TextColumn::make('telepon')
                    ->label('Nomor HP'),

                IconColumn::make('aktif')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([])
            ->actions([
                Action::make('lihat')
                    ->label('Lihat Detail')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn (Warga $record) => '/app/view-warga?id=' . $record->id),

                Action::make('hapus')
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->form([
                        Forms\Components\Radio::make('tipe_hapus')
                            ->label('Pilih jenis penghapusan')
                            ->options([
                                'soft'      => 'Tidak Permanent',
                                'permanent' => 'Permanent',
                            ])
                            ->required(),
                    ])
                    ->modalHeading('Hapus Data Warga')
                    ->modalDescription('Apakah yakin ingin menghapus data warga ini?')
                    ->modalSubmitActionLabel('Hapus')
                    ->action(function (Warga $record, array $data) {
                        if ($data['tipe_hapus'] === 'permanent') {
                            $record->forceDelete();
                        } else {
                            $record->delete();
                        }
                        \Filament\Notifications\Notification::make()
                            ->title('Data warga berhasil dihapus')
                            ->success()
                            ->duration(3000)
                            ->send();
                    }),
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
            'index'  => Pages\ListWargas::route('/'),
            'create' => Pages\CreateWarga::route('/create'),
            'edit'   => Pages\EditWarga::route('/{record}/edit'),
        ];
    }
}