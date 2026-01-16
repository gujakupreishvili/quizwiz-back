<?php

namespace App\Filament\Resources\Answers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnswerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('question_id')
                    ->relationship('question', 'question', function ($query) {
                        $query->whereHas('quiz', function ($q) {
                            $q->where('user_id', auth()->id());
                        });
                    })
                    ->required(),
                TextInput::make('answer')
                    ->required(),
                Toggle::make('is_correct')
                    ->required(),
            ]);
    }
}
