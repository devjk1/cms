<?php

namespace App\Actions\Location;

use App\Models\City;
use App\Models\Country;
use App\Models\Location;
use App\Models\State;

class StoreLocationAction
{
    public function execute(
        ?int        $locationId,
        ?int        $cityId,
        ?int        $stateId,
        ?int        $countryId,
        ?string     $cityName,
        ?string     $stateName,
        ?string     $countryName,
    ): ?Location
    {
        $location = null;

        if ($locationId) {
            $location = Location::findOrFail($locationId);
        } else if ($countryName) {
            $city       = null;
            $state      = null;
            $country    = null;

            if ($cityId) {
                $city = City::find($cityId);
            } else if ($cityName) {
                $city = City::where('name', $cityName)->first()
                    ?? City::create(['name' => $cityName]);
            }
            if ($stateId) {
                $state = State::find($stateId);
            } else if ($stateName) {
                $state = State::where('name', $stateName)->first()
                    ?? State::create(['name' => $stateName]);
            }
            if ($countryId) {
                $country = Country::find($countryId);
            } else {
                $country = Country::where('name', $countryName)->first()
                    ?? Country::create(['name' => $countryName]);
            }

            $location = Location
                ::when($city, function ($query, $city) {
                    $query->where('city_id', $city->id);
                })
                ->when(is_null($city), function ($query) {
                    $query->whereNull('city_id');
                })
                ->when($state, function ($query, $state) {
                    $query->where('state_id', $state->id);
                })
                ->when(is_null($state), function ($query) {
                    $query->whereNull('state_id');
                })
                ->where('country_id', $country->id)
                ->first();

            if ($location) {
                return $location;
            }

            $location = Location::make();
            if ($city)  $location->city()->associate($city->id);
            if ($state) $location->state()->associate($state->id);

            $location->country()->associate($country->id);
            $location->save();
        }

        return $location;
    }
}
