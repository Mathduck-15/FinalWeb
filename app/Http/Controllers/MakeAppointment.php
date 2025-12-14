<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MakeAppointment extends Controller
{

    public function createAppointment(Request $request)
{
    // Retrieve the 'service' value from the form
    $service = $request->input('service');

    // Pass the 'service' value to the view
    return view('appointment', ['service' => $service]);
}
    //
}
