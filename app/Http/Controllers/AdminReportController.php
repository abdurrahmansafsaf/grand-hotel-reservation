<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Payment;

class AdminReportController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        // Tamamlanan rezervasyon tutarı
        $totalRevenue = Reservation::where(
            'status', 'completed'
        )->sum('total_price');

        // Onaylanan rezervasyon tutarı
        $expectedRevenue = Reservation::where(
            'status', 'confirmed'
        )->sum('total_price');

        // Onay bekleyen rezervasyon tutarı
        $pendingRevenue = Reservation::where(
            'status', 'pending'
        )->sum('total_price');

        // Tamamlanan rezervasyon sayısı
        $completedCount = Reservation::where(
            'status', 'completed'
        )->count();

        // Başarılı test ödemelerinin toplamı
        $paidRevenue = Payment::where(
            'status', 'paid'
        )->sum('amount');

        // Başarılı ödeme sayısı
        $paidCount = Payment::where(
            'status', 'paid'
        )->count();

        // Bekleyen ödeme tutarı
        $pendingPaymentRevenue = Payment::where(
            'status', 'pending'
        )->sum('amount');

        // Rezervasyon bilgileri
        $reservations = Reservation::with([
            'user',
            'room.roomType'
        ])
        ->whereIn('status', ['confirmed', 'completed'])
        ->latest('id')
        ->get();

        // Rezervasyonlara ait başarılı ödemeler
        $paidAmounts = Payment::where('status', 'paid')
            ->whereIn(
                'reservation_id',
                $reservations->pluck('id')
            )
            ->selectRaw(
                'reservation_id, SUM(amount) as paid_amount'
            )
            ->groupBy('reservation_id')
            ->pluck('paid_amount', 'reservation_id');

        // Tahsil edilmeyen rezervasyon tutarı
        $unpaidRevenue = 0;

        foreach ($reservations as $reservation) {

            $paidAmount = (float) $paidAmounts->get(
                $reservation->id, 0
            );

            $reservation->paid_amount = $paidAmount;

            $reservation->remaining_amount = max(
                0,
                round(
                    (float) $reservation->total_price
                    - $paidAmount,
                    2
                )
            );

            $reservation->payment_status =
                $reservation->remaining_amount <= 0
                ? 'paid'
                : ($paidAmount > 0 ? 'partial' : 'unpaid');

            $unpaidRevenue +=
                $reservation->remaining_amount;
        }

        return view('admin.reports.index', compact(
            'totalRevenue',
            'expectedRevenue',
            'pendingRevenue',
            'completedCount',
            'reservations',
            'paidRevenue',
            'paidCount',
            'pendingPaymentRevenue',
            'unpaidRevenue'
        ));
    }
}