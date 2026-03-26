<?php

namespace App\Http\Controllers;

use app/Models/Organisation;
use app/Http/Controllers/Controller;

class OrganizationController extends Controller
{
    public function index()
    {
        $organisations = (new Organisation())->newQuery()->get();
        dd($organisations);
    }

    public function store()
    {
        $organisation = new Organisation();
        $organisation->address = "Komsomolskay 31A";
        $organisation->description = "TOP IT Collage - колледж цифровых технологий";
        $organisation->rating = 10;
        $organisation->save();

        dd($organisation);
        
    }
}
