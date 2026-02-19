<?php

namespace App\Queries\Search;

use App\Models\Location;

class SearchLocationsQuery
{
    public function execute(?string $search)
    {
        if ($search) {
            return Location::with([
                'city',
                'state',
                'country',
            ])
                ->leftJoin('cities', 'locations.city_id', '=', 'cities.id')
                ->leftJoin('states', 'locations.state_id', '=', 'states.id')
                ->join('countries', 'locations.country_id', '=', 'countries.id')
                ->select(
                    'locations.*',
                    'cities.name',
                    'states.name',
                    'countries.name',
                )
                ->where('cities.name', 'like', "%{$search}%")
                ->orWhere('states.name', 'like', "%{$search}%")
                ->orWhere('countries.name', 'like', "%{$search}%");
        }
        return Location::query();
    }
}
