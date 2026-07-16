<?php

namespace App\Filament\Desa\Resources;

use App\Filament\Desa\Resources\TarifAirResource\Pages;
use App\Models\TarifAir;
use Filament\Forms;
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
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 1;

public static function shouldRegisterNavigation(): bool
{
    $user = \Illuminate\Support\Facades\Auth::user();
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
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_tarif')
                    ->label('Nama Golongan')
                    ->required()
                    ->maxLength(100),

                Forms\Components\TextInput::make('harga_per_m3')
                    ->label('Harga per m³ (Rp)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),

                Forms\Components\TextInput::make('biaya_admin')
                    ->label('Biaya Abodemen (Rp)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->default(10000),
            ]);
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
            ->actions([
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
            'index'  => Pages\ListTarifAirs::route('/'),
            'create' => Pages\CreateTarifAir::route('/create'),
            'edit'   => Pages\EditTarifAir::route('/{record}/edit'),
        ];
    }
}