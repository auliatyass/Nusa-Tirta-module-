<?php
namespace App\Filament\Petugas\Resources;

use App\Filament\Petugas\Resources\MeteranResource\Pages;
use App\Models\Meteran;
use App\Models\PelangganAir;
use App\Models\TarifAir;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\PencatatanMeter;
use App\Models\TagihanAir;

class MeteranResource extends Resource
{
    protected static ?string $model = Meteran::class;
    protected static ?string $navigationIcon = 'heroicon-o-signal';
    protected static ?string $navigationLabel = 'Data Meteran Warga';
    protected static ?string $pluralModelLabel = 'Data Meteran Warga';
    protected static ?string $modelLabel = 'Meteran';
    protected static ?int $navigationSort = 3;
	
    public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    if (!$user) return false;
    return \App\Models\MenuPermission::isAllowed($user->role_id, 'data_meteran', $user->tenant_id);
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
            Forms\Components\Section::make('Data Pelanggan')
                ->schema([
                    Forms\Components\Select::make('id_tarif')
                        ->label('Golongan Tarif')
                        ->options(fn () => TarifAir::where('tenant_id', Auth::user()->tenant_id)
                            ->pluck('nama_tarif', 'id_tarif')->toArray())
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('id_pelanggan')
                        ->label('Nama Pelanggan')
                        ->options(fn () => PelangganAir::where('tenant_id', Auth::user()->tenant_id)
                            ->with('warga')
                            ->get()
                            ->pluck('warga.nama_lengkap', 'id_pelanggan')
                            ->toArray())
                        ->searchable()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if (!$state) {
                                $set('lokasi', null);
                                $set('nomor_meter', null);
                                return;
                            }
                            $pelanggan = \App\Models\PelangganAir::with('warga')
                                ->find($state);
                            if ($pelanggan && $pelanggan->warga) {
                                $set('lokasi', $pelanggan->warga->alamat);
                                $set('nomor_meter', $pelanggan->warga->telepon);
                            }
                        }),

                    Forms\Components\TextInput::make('lokasi')
                        ->label('Alamat Rumah Lengkap')
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('nomor_meter')
                        ->label('Nomor HP')
                        ->maxLength(20),
                ])
                ->columns(2),

            Forms\Components\Section::make('Data Meteran')
                ->schema([
                    Forms\Components\TextInput::make('angka_meter')
                        ->label('Angka Meteran Awal')
                        ->numeric()
                        ->required()
                        ->default(0),

                    Forms\Components\DatePicker::make('periode')
                        ->label('Periode (Tanggal Pendaftaran)')
                        ->required()
                        ->default(now()),

                    Forms\Components\Select::make('status_pembayaran')
                        ->label('Status Pembayaran Awal')
                        ->options([
                            'lunas'       => 'Lunas',
                            'belum_lunas' => 'Belum Lunas',
                        ])
                        ->required()
                        ->default('lunas'),
                ])
                ->columns(2),
        ]);
}
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pelanggan.warga.nama_lengkap')
                    ->label('Nama Pelanggan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nomor_meter')
                    ->label('Nomor HP'),

                TextColumn::make('tarif.nama_tarif')
                    ->label('Golongan'),

                TextColumn::make('lokasi')
                    ->label('Lokasi')
                    ->limit(30),

                TextColumn::make('barcode')
                    ->label('Barcode'),

                TextColumn::make('angka_meter')
                    ->label('Angka Meter')
                    ->suffix(' m³'),

                TextColumn::make('id_meteran')
    ->label('Status Bulan Ini')
    ->badge()
    ->formatStateUsing(function ($state) {
        $bulan = now()->month;
        $tahun = now()->year;

        $pencatatan = \App\Models\PencatatanMeter::where('id_meteran', $state)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        if (!$pencatatan) return 'Belum Ada';

        $tagihan = \App\Models\TagihanAir::where('id_pencatatan', $pencatatan->id_pencatatan)->first();

        if (!$tagihan) return 'Belum Ada';

        return $tagihan->STATUS === 'sudah_bayar' ? 'Lunas' : 'Belum Lunas';
    })
    ->color(function ($state) {
        $bulan = now()->month;
        $tahun = now()->year;

        $pencatatan = \App\Models\PencatatanMeter::where('id_meteran', $state)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        if (!$pencatatan) return 'gray';

        $tagihan = \App\Models\TagihanAir::where('id_pencatatan', $pencatatan->id_pencatatan)->first();

        if (!$tagihan) return 'gray';

        return $tagihan->STATUS === 'sudah_bayar' ? 'success' : 'danger';
    }),
            ])
            ->filters([])
            ->actions([
    Tables\Actions\Action::make('cetak_qr')
        ->label('Cetak QR')
        ->icon('heroicon-o-qr-code')
        ->color('success')
        ->url(fn (Meteran $record) => '/app/cetak-qr/' . $record->id_meteran)
        ->openUrlInNewTab(),

    Tables\Actions\EditAction::make()
        ->label('Edit')
        ->modalHeading('Edit Data Meteran')
        ->modalDescription('Ubah data meteran warga di bawah ini.')
        ->modalSubmitActionLabel('Simpan')
        ->successNotificationTitle('Data meteran berhasil diperbarui!'),

    Tables\Actions\DeleteAction::make()
        ->label('Hapus')
        ->modalHeading('Hapus Data Meteran')
        ->modalDescription('Apakah kamu yakin ingin menghapus data meteran ini? Tindakan ini tidak dapat dibatalkan.')
        ->modalSubmitActionLabel('Ya, Hapus!')
        ->successNotificationTitle('Data meteran berhasil dihapus!'),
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
            'index'  => Pages\ListMeterans::route('/'),
            'create' => Pages\CreateMeteran::route('/create'),
        ];
    }

    }