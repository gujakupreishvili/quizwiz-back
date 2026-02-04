<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable =[
      'email',
      "phone",
      'social_media'
    ];

    protected $casts = [
        'social_media' => 'array',
    ];
}
