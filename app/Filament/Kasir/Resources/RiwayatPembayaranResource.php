<?php
namespace App\Filament\Kasir\Resources;

use App\Filament\Kasir\Resources\RiwayatPembayaranResource\Pages;
use App\Models\TagihanAir;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;

class RiwayatPembayaranResource extends Resource
{
    protected static ?string $model = TagihanAir::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Riwayat Pembayaran';
    protected static ?string $pluralModelLabel = 'Riwayat Pembayaran';
    protected static ?string $modelLabel = 'Riwayat';
    protected static ?int $navigationSort = 3;
	
    public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    if (!$user) return false;
    return \App\Models\MenuPermission::isAllowed($user->role_id, 'riwayat_pembayaran', $user->tenant_id);
}

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', Auth::user()->tenant_id)
            ->where('STATUS', 'sudah_bayar')
            ->with(['pencatatan.meteran.pelanggan.warga']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pencatatan.meteran.pelanggan.warga.nama_lengkap')
                    ->label('Nama Warga')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pencatatan.meteran.barcode')
                    ->label('Barcode'),

                TextColumn::make('bulan')
                    ->label('Periode')
                    ->formatStateUsing(fn ($record) => \Carbon\Carbon::create($record->tahun, $record->bulan)->translatedFormat('F Y')),

                TextColumn::make('pencatatan.pemakaian')
                    ->label('Pemakaian')
                    ->suffix(' m³'),

                TextColumn::make('total_tagihan')
                    ->label('Total Tagihan')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),

                TextColumn::make('tanggal_tagihan')
                    ->label('Tanggal Bayar')
                    ->dateTime('d M Y, H:i'),

               TextColumn::make('STATUS')
    ->label('Status Bulan Ini')
    ->badge()
    ->color('success')
    ->formatStateUsing(fn () => 'Lunas'),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\Action::make('cetak_struk')
                    ->label('🖨️ Cetak Struk')
                    ->color('info')
                    ->icon('heroicon-o-printer')
                    ->url(fn (TagihanAir $record) => '/kasir/cetak-struk/' . $record->id_tagihan)
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListRiwayatPembayarans::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}