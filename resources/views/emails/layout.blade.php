<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'QuizWiz Email' }}</title>
</head>
<body style="background-color: #f6f6f6; margin: 0; padding: 0; font-family: Arial, sans-serif;">
    <div style="max-width: 600px; margin: 0 auto; padding: 40px 20px;">

        <div style="text-align: center; margin-bottom: 30px;">
            <img src="{{ asset('logo.png') }}" alt="QuizWiz" style="width: 100px;">
        </div>

        <div style="background: white; padding: 40px; border-radius: 10px;">
            <h1 style="text-align: center; color: #333; margin-bottom: 20px;">
                {{ $heading }}
            </h1>

            <p style="color: #666; margin-bottom: 15px;">
                Hi {{ $user->name }},
            </p>

            <p style="color: #666; margin-bottom: 30px;">
                {{ $messageLine }}
            </p>

            <div style="text-align: center;">
                <a href="{{ $url }}"
                   style="display: inline-block; padding: 15px 50px; background-color: #4b69fd; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">
                    {{ $buttonText }}
                </a>
            </div>
        </div>
    </div>
</body>
</html>