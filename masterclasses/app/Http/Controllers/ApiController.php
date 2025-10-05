<?php

namespace App\Http\Controllers;
use App\Http\Resources\MasterClassResourceCollection;
use App\Http\Resources\MasterClassResource;
use App\Http\Resources\MasterClassDetailsResource;
use App\Models\Workshop;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function list()
    {
        return new MasterClassResourceCollection(
            Workshop::with('type')->paginate(5)
        ); 
    }

    public function detail($id)
    {
        $masterclass = Workshop::with('type')->findOrFail($id);
        return new MasterClassDetailsResource($masterclass);
    }

}
