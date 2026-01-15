<?php

namespace App\Filament\Resources\Quizzes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class QuizForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Select::make('user_id')
                //     ->relationship('user', 'name')
                //     ->required(),
                Select::make('difficulty_id')
                    ->relationship('difficulty', 'name')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('duration')
                    ->required()
                    ->numeric(),
            ]);
    }
}
