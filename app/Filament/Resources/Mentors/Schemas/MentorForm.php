<?php

namespace App\Filament\Resources\Mentors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Parfaitementweb\FilamentCountryField\Forms\Components\Country;

class MentorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('name')
                    ->label('Nama Mentor')
                    ->required()
                    ->maxLength(255),

                Country::make('country')
                    ->label('Negara')
                    ->searchable()
                    ->required(),
            ]);
    }
}
