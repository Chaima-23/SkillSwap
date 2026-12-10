<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

class CreditController extends Controller
{
    public function index()
    {
        $transactions = auth()->user()->transactions();

        return view('student.credits', [
            'transactions' => (clone $transactions)->with('booking.offer')->latest()->get(),
            'earned' => (clone $transactions)->where('amount', '>', 0)->sum('amount'),
            'spent' => abs((clone $transactions)->where('amount', '<', 0)->sum('amount')),
        ]);
    }
}
