<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class AdminReservationController extends Controller
{
    // Tüm rezervasyonları listele
    public function index()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $reservations = Reservation::with([
            'user',
            'room.roomType'
        ])->latest()->get();

        // Ödeme bilgilerini getir
        $payments = Payment::whereIn(
            'reservation_id',
            $reservations->pluck('id')
        )->latest('id')->get()
         ->groupBy('reservation_id');

        foreach ($reservations as $reservation) {

            $reservationPayments = $payments->get(
                $reservation->id,
                collect()
            );

            $paidAmount = $reservationPayments
                ->where('status', 'paid')
                ->sum('amount');

            $reservation->paid_amount = $paidAmount;

            $reservation->has_payment =
                $reservationPayments->isNotEmpty();

            if (
                $paidAmount >= $reservation->total_price
            ) {
                $reservation->payment_status = 'paid';

            } elseif (
                $reservationPayments->contains(
                    'status', 'pending'
                )
            ) {
                $reservation->payment_status = 'pending';

            } elseif ($paidAmount > 0) {

                $reservation->payment_status = 'partial';

            } else {

                $reservation->payment_status = 'unpaid';
            }
        }

        return view(
            'admin.reservations.index',
            compact('reservations')
        );
    }

    // Rezervasyonu onayla
    public function confirm($id)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $reservation = Reservation::findOrFail($id);

        $updated = DB::transaction(function () use ($reservation) {

            $room = Room::lockForUpdate()
                ->findOrFail($reservation->room_id);

            if ($room->status !== 'available') {
                return false;
            }

            return Reservation::where('id', $reservation->id)
                ->where('status', 'pending')
                ->where('check_in', '>=', now()->toDateString())
                ->update([
                    'status' => 'confirmed'
                ]);

        }, 3);

        if (!$updated) {

            return back()->with(
                'error',
                'Bu rezervasyon onaylanamaz.'
            );
        }

        return back()->with(
            'success',
            'Rezervasyon başarıyla onaylandı.'
        );
    }

    // Rezervasyonu reddet
    public function reject($id)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $result = DB::transaction(function () use ($id) {

            $reservation = Reservation::lockForUpdate()
                ->findOrFail($id);

            if ($reservation->status !== 'pending') {

                return [
                    'success' => false,
                    'message' => 'Bu rezervasyon reddedilemez.'
                ];
            }

            $activePayment = Payment::where(
                'reservation_id',
                $reservation->id
            )
                ->whereIn('status', ['pending', 'paid'])
                ->exists();

            if ($activePayment) {

                return [
                    'success' => false,
                    'message' => 'Ödeme işlemi bulunan rezervasyon reddedilemez.'
                ];
            }

            $reservation->update([
                'status' => 'rejected'
            ]);

            return [
                'success' => true,
                'message' => 'Rezervasyon reddedildi.'
            ];

        }, 3);

        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    // Rezervasyonu tamamla
    public function complete($id)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $result = DB::transaction(function () use ($id) {

            $reservation = Reservation::lockForUpdate()
                ->findOrFail($id);

            if ($reservation->status !== 'confirmed') {

                return [
                    'success' => false,
                    'message' => 'Sadece onaylanmış rezervasyonlar tamamlanabilir.'
                ];
            }

            if (
                $reservation->check_out->toDateString()
                > now()->toDateString()
            ) {

                return [
                    'success' => false,
                    'message' => 'Rezervasyonun çıkış tarihi henüz gelmedi.'
                ];
            }

            $pendingPayment = Payment::where(
                'reservation_id',
                $reservation->id
            )
                ->where('status', 'pending')
                ->exists();

            if ($pendingPayment) {

                return [
                    'success' => false,
                    'message' => 'Bekleyen ödeme işlemi bulunmaktadır.'
                ];
            }

            // Toplam başarılı ödeme tutarı
            $paidAmount = Payment::where(
                'reservation_id',
                $reservation->id
            )
                ->where('status', 'paid')
                ->sum('amount');

            // Rezervasyon ücretinin tamamı ödenmiş olmalı
            if (
                round((float) $paidAmount, 2)
                < round((float) $reservation->total_price, 2)
            ) {

                return [
                    'success' => false,
                    'message' => 'Rezervasyon tamamlanmadan önce ücretin tamamı ödenmelidir.'
                ];
            }

            $reservation->update([
                'status' => 'completed'
            ]);

            return [
                'success' => true,
                'message' => 'Rezervasyon başarıyla tamamlandı.'
            ];

        }, 3);

        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    // Rezervasyonu sil
    public function destroy($id)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $result = DB::transaction(function () use ($id) {

            $reservation = Reservation::lockForUpdate()
                ->findOrFail($id);

            // Silinebilecek rezervasyon durumları
            if (!in_array($reservation->status, [
                'pending',
                'rejected',
                'cancelled'
            ])) {

                return [
                    'success' => false,
                    'message' => 'Onaylanmış veya tamamlanmış rezervasyonlar silinemez.'
                ];
            }

            // Finansal kayıtları koru
            $hasPayment = Payment::where(
                'reservation_id',
                $reservation->id
            )->exists();

            if ($hasPayment) {

                return [
                    'success' => false,
                    'message' => 'Ödeme kaydı bulunan rezervasyon silinemez.'
                ];
            }

            // Veritabanından sil
            $reservation->delete();

            return [
                'success' => true,
                'message' => 'Rezervasyon başarıyla silindi.'
            ];

        }, 3);

        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }
}