<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class InquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // --- Informasi Dasar Pengirim ---
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->prefixIcon('heroicon-m-user') // Gunakan prefixIcon untuk Form
                    ->required(),

                TextInput::make('email')
                    ->label('Alamat Email')
                    ->prefixIcon('heroicon-m-envelope')
                    ->email()
                    ->required(),

                TextInput::make('website')
                    ->label('Website / Portfolio')
                    ->prefixIcon('heroicon-m-globe-alt')
                    ->placeholder('https://example.com')
                    ->url()
                    ->default(null),

                TextInput::make('source')
                    ->label('Darimana mereka tahu kita?')
                    ->prefixIcon('heroicon-m-magnifying-glass')
                    ->placeholder('Contoh: Instagram, LinkedIn, dsb')
                    ->default(null),

                // --- Detail Project ---
                TextInput::make('budget')
                    ->label('Estimasi Budget')
                    ->prefixIcon('heroicon-m-banknotes')
                    ->placeholder('Contoh: Rp 10.000.000')
                    ->default(null),

                TextInput::make('timeline')
                    ->label('Target Timeline')
                    ->prefixIcon('heroicon-m-calendar')
                    ->placeholder('Contoh: 1-3 Bulan')
                    ->default(null),

                Textarea::make('services')
                    ->label('Layanan yang Diminati')
                    ->placeholder('Layanan yang dipilih oleh klien')
                    ->rows(2)
                    ->default(null)
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Pesan Utama / Brief')
                    ->placeholder('Detail project yang diinginkan klien')
                    ->rows(4)
                    ->default(null)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}