<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminCustomerController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $customers = User::where('role', 'customer')
            ->withCount('reservations')
            ->withSum([
                'reservations as completed_total' => function ($query) {
                    $query->where('status', 'completed');
                }
            ], 'total_price')
            ->latest('id')
            ->get();

        return view('admin.customers.index', compact('customers'));
    }
}