<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Number;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NumberController extends Controller
{
    public function numbers(Request $request)
    {
        $numbers = Number::all();

        return response()->json([
            'status' => 'success',
            'numbers' => $numbers,
        ]);
    }
}
