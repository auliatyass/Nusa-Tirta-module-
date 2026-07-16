<?php
namespace App\Filament\Petugas\Pages;
use Filament\Pages\Page;
class CatatAngkaMeter extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-pencil-square';
    protected static string $view = 'filament.petugas.pages.catat-angka-meter';
    protected static ?string $navigationLabel = 'Catat Angka Meter';
    protected static ?string $title = 'Catat Angka Meter';
    protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}