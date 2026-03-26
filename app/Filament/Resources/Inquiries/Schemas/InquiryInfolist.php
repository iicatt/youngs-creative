<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class InquiryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // --- Informasi Klien ---
                TextEntry::make('name')
                    ->label('Nama Pengirim')
                    ->weight('bold')
                    ->icon('heroicon-m-user'),

                TextEntry::make('email')
                    ->label('Alamat Email')
                    ->icon('heroicon-m-envelope')
                    ->color('primary'),

                TextEntry::make('website')
                    ->label('Website Perusahaan')
                    ->icon('heroicon-m-globe-alt')
                    ->placeholder('-'),

                TextEntry::make('source')
                    ->label('Sumber Informasi (Lead Source)')
                    ->icon('heroicon-m-magnifying-glass')
                    ->placeholder('-'),

                // --- Detail Project ---
                TextEntry::make('services')
                    ->label('Layanan yang Diminta')
                    ->badge()
                    ->color('success')
                    ->separator(',')
                    ->columnSpanFull(),

                TextEntry::make('description')
                    ->label('Pesan / Deskripsi Project')
                    ->markdown()
                    ->columnSpanFull(),

                // --- Logistik ---
                TextEntry::make('budget')
                    ->label('Estimasi Budget')
                    ->icon('heroicon-m-banknotes')
                    ->color('warning'),

                TextEntry::make('timeline')
                    ->label('Target Waktu')
                    ->icon('heroicon-m-calendar-days')
                    ->color('info'),

                // --- Waktu Masuk ---
                TextEntry::make('created_at')
                    ->label('Diterima Pada')
                    ->dateTime('d M Y, H:i'),
            ]);
    }
}