<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('hero_title')
                    ->required()
                    ->default('WE DON\'T JUST CREATE. WE TRANSCEND.'),
                Textarea::make('hero_subtitle')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('contact_email')
                    ->email()
                    ->required()
                    ->default('hello@youngscreative.com'),
                Textarea::make('studio_address')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('instagram_url')
                    ->url()
                    ->default(null),
                TextInput::make('linkedin_url')
                    ->url()
                    ->default(null),
                TextInput::make('behance_url')
                    ->url()
                    ->default(null),
            ]);
    }
}
