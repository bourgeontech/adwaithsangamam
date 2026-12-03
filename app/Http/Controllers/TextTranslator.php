<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class TextTranslator extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $text = $request->input('word');
        $response = Http::get('https://translate.googleapis.com/translate_a/single', [
            'client' => 'gtx',
            'sl' => 'en',
            'tl' => 'ml',
            'dt' => 't',
            'q' => urlencode($text),
        ]);
        
        $jsonData = $response->json();

        if(isset($jsonData[0][0][0])){
            $response = array("name"=>$jsonData[0][0][0]);
            return response()->json($response);
        }else{
            return false;
        }
    }
}
