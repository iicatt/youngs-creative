<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SiteSettingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('hero_title'),
                TextEntry::make('hero_subtitle')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('contact_email'),
                TextEntry::make('studio_address')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('instagram_url')
                    ->placeholder('-'),
                TextEntry::make('linkedin_url')
                    ->placeholder('-'),
                TextEntry::make('behance_url')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
