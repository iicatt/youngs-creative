<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set; // <--- Import ini yang diperbaiki
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // --- Pengaturan Status ---
                Toggle::make('is_featured')
                    ->label('Feature on Homepage')
                    ->helperText('Aktifkan untuk menampilkan karya ini di halaman depan')
                    ->default(false)
                    ->required(),

                // --- Informasi Utama ---
                TextInput::make('title')
                    ->label('Judul Project')
                    ->required()
                    ->live(onBlur: true) // Memicu update slug saat kursor pindah
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                    
                TextInput::make('slug')
                    ->label('URL Slug')
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('category')
                    ->label('Kategori')
                    ->required()
                    ->options([
                        'Photography & Videography' => 'Photography & Videography',
                        'Graphic Design & Branding' => 'Graphic Design & Branding',
                        'Web Development' => 'Web Development',
                        'Creative Direction' => 'Creative Direction',
                    ]),
                    
                TextInput::make('client_name')
                    ->label('Nama Klien')
                    ->placeholder('Contoh: Barokah Putri')
                    ->default(null),

                // --- Visual & Deskripsi ---
                FileUpload::make('image_path')
                    ->label('Cover Image')
                    ->image()
                    ->imageEditor()
                    ->directory('portfolio')
                    ->required()
                    ->columnSpanFull(),
                    
                RichEditor::make('description')
                    ->label('Project Case Study')
                    ->toolbarButtons([
                        'blockquote', 'bold', 'bulletList', 'h2', 'h3', 'italic', 'link', 'orderedList', 'redo', 'strike', 'undo',
                    ])
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}