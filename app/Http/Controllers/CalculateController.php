<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CalculateController extends Controller
{
    public function index($param1, $param2) {
        Log::info('============== START Index Function ==============');
        $utils = new Utils();

        // dd('STOP'); // To see kung saan nagkaron ng error
        $sum = $this->addNumbers($param1, $param2);
        $difference = $this->subNumbers($param1, $param2);
        $product = $utils->product($param1, $param2);
        $quotient = $utils->quotient($param1, $param2);

        Log::info('Sum = ' . $sum);
        Log::info('Difference = ' . $difference);
        Log::info('Product = ' . $product);
        Log:info('Quotient = ' . $quotient);


        Log::info('============== END Index Function ==============');
                                // {'product' => $product}
        return view('calculate', compact('sum','difference','product', 'quotient'));   // compact is a simplified way
    }

    public function addNumbers($num1, $num2){
        return $num1 + $num2;
    }

    public function subNumbers($num1, $num2){
        return $num1 - $num2;
    }
}
