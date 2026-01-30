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
		return $schema->components([
			Select::make('difficulty_id')
				->relationship('difficulty', 'name')
				->required(),

			TextInput::make('title')
				->required(),

			Textarea::make('description')
				->rows(4)
				->maxLength(1000)
				->nullable(),

			TextInput::make('duration')
				->numeric()
				->required(),

			Select::make('categories')
				->multiple()
				->relationship('categories', 'name')
				->preload()
				->required(),

			FileUpload::make('image')
				->image()
				->disk('public')
				->directory('quizzes')
				->nullable(),
			Repeater::make('questions')
				->relationship()
				->label('Questions')
				->schema([
					Textarea::make('question')
						->required(),

					TextInput::make('points')
						->numeric()
						->minValue(1)
						->default(1)
						->live()
						->helperText('Points must equal the number of correct answers')
						->required(),

					Repeater::make('answers')
						->relationship()
						->label('Answers')
						->schema([
							TextInput::make('answer')
								->required(),

							Toggle::make('is_correct')
								->label('Correct')
								->required(),
						])
						->minItems(4)
						->maxItems(4)
						->required(),
				])
				->rule(function () {
					return function (string $attribute, array $questions, callable $fail): void {
						foreach ($questions as $question) {
							$points = (int) ($question['points'] ?? 0);
							$answers = $question['answers'] ?? [];

							if ($points < 1 || empty($answers)) {
								continue;
							}

							$correctCount = collect($answers)
								->where('is_correct', true)
								->count();

							if ($correctCount !== $points) {
								$fail(
									'Each question must have exactly ' .
									$points .
									' correct answers.'
								);
							}
						}
					};
				})
				->minItems(1)
				->collapsible()
				->columnSpanFull(),
		]);
	}
}
