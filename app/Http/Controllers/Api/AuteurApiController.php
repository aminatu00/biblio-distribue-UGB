<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuteurUGB;

class AuteurApiController extends Controller
{
    public function index()
    {
        $auteurs = AuteurUGB::all();
        return response()->json($auteurs);
    }
}
