<?php

namespace App\Actions\Publisher;

use App\Models\Publisher;

class UpdateExistingPublisherAction
{
    public function execute(
        Publisher   $publisher,
        string      $name,
    ): Publisher
    {
        $publisher->name = $name;

        $publisher->save();

        return $publisher;
    }
}
