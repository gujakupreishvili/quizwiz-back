@include('emails.layout', [
    'title' => 'Verify Your Email',
    'heading' => 'Verify your email address',
    'messageLine' => "You're almost there! Please verify your email address to get started.",
    'buttonText' => 'Verify Email',
    'url' => $url,
    'user' => $user,
])