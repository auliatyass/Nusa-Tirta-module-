<?php

namespace App\Filament\Petugas\Pages;

use Filament\Pages\Page;

class DataWargaMeteran extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static string $view = 'filament.petugas.pages.data-warga-meteran';
    protected static ?string $navigationLabel = 'Data Warga & Meteran';
    protected static ?string $title = 'Data Warga & Meteran';
    protected static ?int $navigationSort = 2;

	public static function shouldRegisterNavigation(): bool
{
    return false;
}
}