<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TenantResource\Pages;
use App\Models\Tenant;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Data Desa';
    protected static ?string $pluralModelLabel = 'Data Desa';
    protected static ?string $modelLabel = 'Desa';
    protected static ?string $navigationGroup = 'Manajemen Sistem';
    protected static ?int $navigationSort = 1;

    public static function isScopedToTenant(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Wilayah')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('province')
                                ->label('Provinsi')
                                ->options(fn() => Province::orderBy('name')->pluck('name', 'code')->toArray())
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(function (Set $set) {
                                    $set('regency', null);
                                    $set('district', null);
                                    $set('village_code', null);
                                    $set('CODE', null);
                                })
                                ->required(),

                            Select::make('regency')
                                ->label('Kabupaten/Kota')
                                ->options(
                                    fn(Get $get) => $get('province')
                                    ? City::where('province_code', $get('province'))
                                        ->orderBy('name')->pluck('name', 'code')->toArray()
                                    : []
                                )
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(function (Set $set) {
                                    $set('district', null);
                                    $set('village_code', null);
                                    $set('CODE', null);
                                })
                                ->disabled(fn(Get $get) => !$get('province'))
                                ->required(),

                            Select::make('district')
                                ->label('Kecamatan')
                                ->options(
                                    fn(Get $get) => $get('regency')
                                    ? District::where('city_code', $get('regency'))
                                        ->orderBy('name')->pluck('name', 'code')->toArray()
                                    : []
                                )
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(function (Set $set) {
                                    $set('village_code', null);
                                    $set('CODE', null);
                                })
                                ->disabled(fn(Get $get) => !$get('regency'))
                                ->required(),

                            Select::make('village_code')
                                ->label('Desa')
                                ->options(
                                    fn(Get $get) => $get('district')
                                    ? Village::where('district_code', $get('district'))
                                        ->orderBy('name')->pluck('name', 'code')->toArray()
                                    : []
                                )
                                ->searchable()
                                ->live()
                                ->afterStateUpdated(function (Get $get, Set $set) {
                                    $province = $get('province');
                                    $regency = $get('regency');
                                    $district = $get('district');
                                    $village = $get('village_code');

                                    if ($province && $regency && $district && $village) {
                                        $set('CODE', $province . '.' . $regency . '.' . $district . '.' . $village);
                                    }

                                    // ✅ Otomatis isi NAME dari nama desa yang dipilih
                                    if ($village) {
                                        $villageName = Village::where('code', $village)->value('name');
                                        $set('NAME', $villageName);
                                    }
                                })
                                ->disabled(fn(Get $get) => !$get('district'))
                                ->required(),
                            TextInput::make('NAME')
                                ->label('Nama Desa')
                                ->disabled()
                                ->dehydrated()
                                ->maxLength(255),
                            TextInput::make('CODE')
                                ->label('Kode Tenant')
                                ->placeholder('Otomatis terisi dari wilayah')
                                ->disabled()
                                ->dehydrated()
                                ->maxLength(50),
                        ]),

                        TextInput::make('address')
                            ->label('Alamat Lengkap')
                            ->maxLength(255),
                    ]),

                Section::make('Penanggung Jawab')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('village_head_name')
                                ->label('Nama')
                                ->maxLength(100),

                            TextInput::make('email')
                                ->label('Email')
                                ->email()
                                ->maxLength(100),

                            TextInput::make('phone')
                                ->label('Telepon')
                                ->maxLength(20),
                        ]),
                    ]),
                Section::make('Pengaturan')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('STATUS')
                                ->label('Status')
                                ->options([
                                    'active' => 'Aktif',
                                    'inactive' => 'Tidak Aktif',
                                    'suspended' => 'Suspended',
                                ])
                                ->default('active')
                                ->required(),

                            FileUpload::make('logo')
                                ->label('Logo Desa')
                                ->image()
                                ->directory('tenant-logos'),
                        ]),
                    ]),
            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular(),

                TextColumn::make('NAME')
                    ->label('Nama Desa')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('CODE')
                    ->label('Kode Wilayah')
                    ->searchable(),

                TextColumn::make('village_head_name')
                    ->label('Penanggung Jawab')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email'),

                TextColumn::make('phone')
                    ->label('Telepon'),

                TextColumn::make('STATUS')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'warning',
                        'suspended' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('STATUS')
                    ->label('Status')
                    ->options([
                        'active' => 'Aktif',
                        'inactive' => 'Tidak Aktif',
                        'suspended' => 'Suspended',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTenants::route('/'),
            'create' => Pages\CreateTenant::route('/create'),
            'edit' => Pages\EditTenant::route('/{record}/edit'),
        ];
    }
}