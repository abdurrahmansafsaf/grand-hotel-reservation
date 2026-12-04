<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class AdminPaymentController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        // Bütün ödeme işlemleri
        $payments = Payment::with([
            'user',
            'reservation.room.roomType'
        ])
            ->latest('id')
            ->get();

        // Toplam işlem sayısı
        $totalPayments = Payment::count();

        // Başarılı ödemeler
        $paidPayments = Payment::where(
            'status', 'paid'
        )->count();

        // Bekleyen ödemeler
        $pendingPayments = Payment::where(
            'status', 'pending'
        )->count();

        // Başarısız ödemeler
        $failedPayments = Payment::where(
            'status', 'failed'
        )->count();

        // İptal edilen ödemeler
        $cancelledPayments = Payment::where(
            'status', 'cancelled'
        )->count();

        // İade edilen ödemeler
        $refundedPayments = Payment::where(
            'status', 'refunded'
        )->count();

        // Başarılı test ödemelerinin toplamı
        $totalRevenue = Payment::where('status', 'paid')
            ->sum('amount');

        // Bekleyen ödeme tutarı
        $pendingRevenue = Payment::where('status', 'pending')
            ->sum('amount');

        return view('admin.payments.index', compact(
            'payments',
            'totalPayments',
            'paidPayments',
            'pendingPayments',
            'failedPayments',
            'cancelledPayments',
            'refundedPayments',
            'totalRevenue',
            'pendingRevenue'
        ));
    }
}