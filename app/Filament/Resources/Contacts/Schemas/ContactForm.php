<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                Repeater::make('social_media')
                    ->label('Social Media')
                    ->schema([
                        Select::make('platform')
                            ->options([
                                'linkedin' => 'LinkedIn',
                                'facebook' => 'Facebook',
                                'twitter' => 'Twitter',
                                'instagram' => 'Instagram',
                            ])
                            ->required()
                            ->native(false),
                        TextInput::make('link')
                            ->url()
                            ->required()
                            ->placeholder('https://...'),
                    ])
                    ->columns(2)
                    ->addActionLabel('Add social media')
                    ->collapsible()
                    ->defaultItems(0)
                    ->reorderable()
                    ->minItems(0), // ✅ არ არის სავალდებულო
            ]);
    }
}