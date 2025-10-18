<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookingController extends Controller
{
   // app/Http/Controllers/BookingController.php
public function create()
{
    return view('bookings.create', ['rooms' => Room::all()]);
}

public function store(Request $request)
{
    // Validate, book room, send email
}

}
