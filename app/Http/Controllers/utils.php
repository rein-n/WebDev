<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class utils extends Controller
{
    public function index($num1, $num2){

        Log::debug("Starting index with num1: {$num1}, num2:{num2}"); //DEBUG level
        Log::info('Calculating product and quotient'); //INFO level

        $product = $this->product($num1, $num2);
        $quotient = $this->quotient($num1, $num2);

        Log::notice("Product calculated: {$product}"); //NOTICE level
        Log::warning("Quotient calculated: {$quotient} (check for division by zero)"); //WARNING level
    }
   
    public function product($param1, $param2){
        return $param1*$param2;
    }

    public function quotient($param1, $param2){
        if($param2) {
            return $param1/$param2;
        }
        Log::error("Attempted division by zero");
        return null;
    }
}
