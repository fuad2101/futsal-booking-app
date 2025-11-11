<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ambil token user
        $token = $this->getTokenFromRequest($request);
        if (!$token) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        // ambil data user
        $user = $this->getUserFromToken($token);
        // cek apakah auhtorized
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        // validasi inputan
        $validatedData = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'booking_time' => 'required|date_format:Y-m-d H:i:s|after:now',
        ]);
        // temukan field id dari request
        $fieldId = $validatedData['field_id'];
        // create booking
        $booking = Booking::create([
            'field_id' => $fieldId,
            'user_id' => $user->id,
            'booking_time' => $validatedData['booking_time'],
            'status' => 'pending',
        ]);
        return response()->json(['message' => 'Booking created successfully', 'booking' => $booking], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //validasi inputan status
        $validatedData = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);
        // temukan booking berdasarkan id
        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json(['error' => 'Booking not found'], 404);
        }
        // update status booking
        $booking->status = $validatedData['status'];
        $booking->save();
        return response()->json(['message' => 'Booking updated successfully', 'booking' => $booking], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
