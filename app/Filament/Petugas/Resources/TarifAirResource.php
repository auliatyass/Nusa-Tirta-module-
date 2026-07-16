<?php
namespace App\Filament\Petugas\Resources;

use App\Filament\Petugas\Resources\TarifAirResource\Pages;
use App\Models\TarifAir;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;

class TarifAirResource extends Resource
{
    protected static ?string $model = TarifAir::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'Tarif Air';
    protected static ?string $pluralModelLabel = 'Tarif Air';
    protected static ?string $modelLabel = 'Tarif Air';
    protected static ?int $navigationSort = 4;

    public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    if (!$user) return false;
    return \App\Models\MenuPermission::isAllowed($user->role_id, 'tarif_air', $user->tenant_id);
}

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', Auth::user()->tenant_id);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_tarif')
                    ->label('Nama Golongan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('harga_per_m3')
                    ->label('Harga per m³')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),

                TextColumn::make('biaya_admin')
                    ->label('Biaya Abodemen')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
            ])
            ->filters([])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTarifAirs::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}