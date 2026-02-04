<?php

namespace App\Filament\Resources\Contacts\Pages;

use App\Filament\Resources\Contacts\ContactResource;
use App\Models\Contact;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContacts extends ListRecords
{
    protected static string $resource = ContactResource::class;

    protected function getHeaderActions(): array
    {
        // ✅ "New contact" ღილაკი მხოლოდ თუ კონტაქტი არ არსებობს
        if (Contact::count() === 0) {
            return [
                CreateAction::make(),
            ];
        }

        return []; // ✅ ცარიელი = ღილაკი დაიმალება
    }
}