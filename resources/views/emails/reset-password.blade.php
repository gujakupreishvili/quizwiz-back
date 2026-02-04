@include('emails.layout', [
    'title' => 'Reset Your Password',
    'heading' => 'Reset your password',
    'messageLine' => 'You are receiving this email because we received a password reset request for your account. Click the button below to reset your password.',
    'buttonText' => 'Reset Password',
    'url' => $url,
    'user' => $user,
])