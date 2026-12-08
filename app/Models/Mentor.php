<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Parfaitementweb\FilamentCountryField\Forms\Components\Country;

class Mentor extends Model
{
    //

    protected $fillable = [
        'name',
        'country',
    ];
    protected static ?array $cachedCountries = null;

    protected function countryName(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->country) {
                return null;
            }

            if (static::$cachedCountries === null) {
                static::$cachedCountries = Country::make('country')->getCountriesList();
            }

            $code = strtoupper($this->country);

            return static::$cachedCountries[$code] ?? $code;
        });
    }

    protected function countryFlagUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->country) {
                return null;
            }

            return 'https://flagcdn.com/' . strtolower($this->country) . '.svg';
        });
    }
}
