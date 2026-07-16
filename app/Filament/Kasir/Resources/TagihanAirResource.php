<?php
namespace App\Filament\Kasir\Resources;

use App\Filament\Kasir\Resources\TagihanAirResource\Pages;
use App\Models\TagihanAir;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TagihanAirResource extends Resource
{
    protected static ?string $model = TagihanAir::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Tagihan Air';
    protected static ?string $pluralModelLabel = 'Tagihan Air';
    protected static ?string $modelLabel = 'Tagihan';
    protected static ?int $navigationSort = 2;

public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    if (!$user) return false;
    return \App\Models\MenuPermission::isAllowed($user->role_id, 'tagihan_air', $user->tenant_id);
}

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', Auth::user()->tenant_id)
            ->where('STATUS', 'belum_bayar')
            ->with(['pencatatan.meteran.pelanggan.warga', 'pencatatan.meteran.tarif']);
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

                TextColumn::make('STATUS')
    ->label('Status Bulan Ini')
    ->badge()
    ->color('danger')
    ->formatStateUsing(fn () => 'Belum Lunas'),
            ])
            ->filters([])
            ->actions([])
            ->bulkActions([
                BulkAction::make('proses_pembayaran')
                    ->label('💳 Proses Pembayaran')
                    ->color('success')
                    ->icon('heroicon-o-credit-card')
                    ->action(function (Collection $records) {
                        $ids = $records->pluck('id_tagihan')->toArray();
                        Session::put('tagihan_dipilih', $ids);
                        redirect('/kasir/konfirmasi-pembayaran');
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTagihanAirs::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}