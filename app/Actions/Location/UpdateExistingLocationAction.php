<?php

namespace App\Actions\Location;

use App\Models\City;
use App\Models\Country;
use App\Models\Location;
use App\Models\State;
use Illuminate\Support\Facades\DB;

class UpdateExistingLocationAction
{
    public function execute(
        Location        $location,
        ?string         $cityName,
        ?string         $stateName,
        string          $countryName,
    ): Location
    {
        $location->load([
            'city',
            'state',
            'country',
        ]);

        $location = DB::transaction(function () use (
            $location,
            $cityName,
            $stateName,
            $countryName,
        ) {

            if ($location->city) {
                if (is_null($cityName)) {
                    $location->city()->dissociate();
                } else if ($location->city->name !== $cityName) {
                    $location->city()->dissociate();
                    $newCity = City::where('name', $cityName)->first()
                        ?? City::create(['name' => $cityName]);
                    $location->city()->associate($newCity);
                }
            } else {
                if ($cityName) {
                    $newCity = City::where('name', $cityName)->first()
                        ?? City::create(['name' => $cityName]);
                    $location->city()->associate($newCity);
                }
            }

            if ($location->state) {
                if (is_null($stateName)) {
                    $location->state()->dissociate();
                } else if ($location->state->name !== $stateName) {
                    $location->state()->dissociate();
                    $newState = State::where('name', $stateName)->first()
                        ?? State::create(['name' => $stateName]);
                    $location->state()->associate($newState);
                }
            } else {
                if ($stateName) {
                    $newState = State::where('name', $stateName)->first()
                        ?? State::create(['name' => $stateName]);
                    $location->state()->associate($newState);
                }
            }

            if ($location->country->name !== $countryName) {
                $location->country()->dissociate();
                $newCountry = Country::where('name', $countryName)->first()
                    ?? Country::create(['name' => $countryName]);
                $location->country()->associate($newCountry);
            }

            $location->save();

            return $location;
        });

        return $location;
    }
}
