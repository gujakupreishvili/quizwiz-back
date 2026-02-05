<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Question;
use App\Models\Quiz;
use Filament\Notifications\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use phpDocumentor\Reflection\Types\Boolean;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $quizImagePath = storage_path('app/public/quizzes');

        if (!File::exists($quizImagePath)) {
            File::makeDirectory($quizImagePath, 0755, true);
        }

        $categories = Category::all();

        Quiz::factory()
            ->count(30)
            ->create()
            ->each(function (Quiz $quiz) use ( $quizImagePath,  $categories): void {


                $imageName = Str::ulid() . '.jpg';
                $imagePath = $quizImagePath . '/' . $imageName;

                try {

                    $imageContent = Http::timeout(10)->get('https://picsum.photos/640/480')->body();
                    File::put($imagePath, $imageContent);

                    $quiz->update([
                        'image' => "quizzes/$imageName",
                    ]);
                } catch (\Exception $e) {

                    $image = imagecreatetruecolor(640, 480);
                    $backgroundColor = imagecolorallocate(
                        $image,
                        rand(100, 255),
                        rand(100, 255),
                        rand(100, 255)
                    );
                    imagefill($image, 0, 0, $backgroundColor);

                    $textColor = imagecolorallocate($image, 255, 255, 255);
                    $text = 'Quiz #' . $quiz->id;
                    imagestring($image, 5, 280, 230, $text, $textColor);

                    imagejpeg($image, $imagePath, 90);
                    imagedestroy($image);

                    $quiz->update([
                        'image' => "quizzes/$imageName",
                    ]);
                }

                $quiz->categories()->attach(
                    $categories->random(rand(1, 3))->pluck('id')->toArray()
                );
                Question::factory()
                    ->count(10)
                    ->create([
                        'quiz_id' => $quiz->id,
                    ])
                    ->each(function (Question $question): void {

                        $answersCount = rand(3, 5);
                        $multipleCorrect = fake()->boolean(40);

                        $answers = Answer::factory()
                            ->count($answersCount)
                            ->create([
                                'question_id' => $question->id,
                                'is_correct' => false,
                            ]);

                        if ($multipleCorrect) {
                            $correctCount = rand(2, min(3,$answersCount));
                            $answers->random($correctCount)->each(function (Answer $answer) {
                                $answer->update(['is_correct' => true]);
                            });
                        } else {
                            $answers->random(1)->first()->update([
                                'is_correct' => true,
                            ]);
                        }
                    });
            });

        $this->command->info("create");
    }
}