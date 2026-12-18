<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json([
            'cars' => Car::all(),
            'payments' => Payment::with('car')->latest()->get(),
        ]);
    }

    public function storeCar(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'plate_number' => 'required|string|unique:cars',
            'daily_price' => 'required|numeric|min:1',
        ]);

        $car = Car::create($data);

        return response()->json($car, 201);
    }

    public function pay(Request $request)
    {
        $data = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'amount' => 'required|numeric|min:1',
            'method' => 'required|in:cash,card,transfer',
        ]);

        $payment = DB::transaction(function () use ($data) {
            $car = Car::lockForUpdate()->findOrFail($data['car_id']);

            $payment = Payment::create([
                'car_id' => $car->id,
                'amount' => $data['amount'],
                'method' => $data['method'],
                'status' => 'paid',
                'reference' => 'PAY-' . strtoupper(Str::random(8)),
            ]);

            $car->update(['status' => 'rented']);

            return $payment;
        });

        return response()->json($payment->load('car'), 201);
    }
}
