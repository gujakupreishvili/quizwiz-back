<?php

namespace App\Filament\Resources\Quizzes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class QuizForm
{
	public static function configure(Schema $schema): Schema
	{
		return $schema
			->components([
				Select::make('difficulty_id')
					->relationship('difficulty', 'name')
					->required(),

				TextInput::make('title')
					->required(),

				Textarea::make('description')
				   ->label('Description')
				   ->rows(4)
					->maxLength(1000)
					->nullable(),

				TextInput::make('duration')
					->numeric()
					->required(),

				Select::make('categories')
				->label('Categories')
				->multiple()
				->relationship('categories', 'name')
				->preload()
				->required(),

				FileUpload::make('image')
				->label('Quiz Image')
				->image()
				->disk('public')
				->directory('quizzes')
				->imagePreviewHeight('200')
				->nullable(),

				Repeater::make('questions')
					->relationship()
					->label('Questions')
					->schema([
						Textarea::make('question')
							->label('Question')
							->required(),
						TextInput::make('points')
							->label('Points')
							->numeric()
							->minValue(1)
							->default(1)
							->required(),
						Repeater::make('answers')
							->relationship()
							->label('Answers')
							->schema([
								TextInput::make('answer')
									->required(),
								Toggle::make('is_correct')
								->required(),
							])
							->minItems(4)
							->maxItems(4)
							->required()
							->rule(fn () => function (string $attribute, array $value, callable $fail): void {
								$correctCount = collect($value)->where('is_correct', true)->count();

								if ($correctCount !== 1) {
									$fail('Each question must have exactly one correct answer.');
								}
							}),
					])
					->minItems(1)
					->collapsible()
					->columnSpanFull(),
			]);
	}
}
