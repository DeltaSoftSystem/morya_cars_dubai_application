<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cars;

class ajaxController extends Controller
{
    public function getbrand(Request $request)
    {
        $models=cars::distinct()->where('brand',$request->brand)->get(['model']);
        return response()->json($models);
    }
}
