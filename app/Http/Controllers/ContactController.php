<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Filament\Support\Assets\Js;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class ContactController extends Controller
{
    public function index(Contact $contact): JsonResponse
    {
      return response()->json($contact->all());
    }
}
