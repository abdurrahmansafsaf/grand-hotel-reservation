<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ReservationController extends Controller
{
    // Müşterinin rezervasyonlarını listele
    public function index()
    {
        abort_unless(auth()->user()->isCustomer(), 403);

        $reservations = Reservation::with('room.roomType')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('reservations.index', compact('reservations'));
    }

    // Rezervasyon formu
    public function create($id)
    {
        abort_unless(auth()->user()->isCustomer(), 403);

        $room = Room::with('roomType')->findOrFail($id);

        if ($room->status !== 'available') {
            return redirect()->route('rooms.show', $id)
                ->with('error', 'Bu oda şu anda hizmete kapalı.');
        }

        return view('reservations.create', compact('room'));
    }

    // Rezervasyonu kaydet
    public function store(Request $request, $id)
    {
        abort_unless(auth()->user()->isCustomer(), 403);

        $validated = $request->validate([

            'check_in' => 'required|date_format:Y-m-d|after_or_equal:today',

            'check_out' => 'required|date_format:Y-m-d|after:check_in',

            'guests' => 'required|integer|min:1',

        ], [

            'check_in.required' => 'Giriş tarihini seçiniz.',

            'check_in.after_or_equal' => 'Giriş tarihi geçmiş bir tarih olamaz.',

            'check_out.required' => 'Çıkış tarihini seçiniz.',

            'check_out.after' => 'Çıkış tarihi giriş tarihinden sonra olmalıdır.',

            'guests.required' => 'Misafir sayısını seçiniz.',

            'guests.min' => 'En az bir misafir olmalıdır.',

        ]);

        DB::transaction(function () use ($validated, $id) {

            // Odayı kilitle
            $room = Room::with('roomType')
                ->lockForUpdate()
                ->findOrFail($id);

            // Oda durumunu kontrol et
            if ($room->status !== 'available') {

                throw ValidationException::withMessages([
                    'room' => 'Bu oda şu anda hizmete kapalı.',
                ]);
            }

            // Oda kapasitesini kontrol et
            if ($validated['guests'] > $room->roomType->capacity) {

                throw ValidationException::withMessages([
                    'guests' => 'Misafir sayısı oda kapasitesini aşamaz.',
                ]);
            }

            // Tarih çakışması kontrolü
            $existingReservation = Reservation::where(
                'room_id',
                $room->id
            )
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('check_in', '<', $validated['check_out'])
                ->where('check_out', '>', $validated['check_in'])
                ->exists();

            if ($existingReservation) {

                throw ValidationException::withMessages([
                    'check_in' => 'Bu oda seçilen tarihlerde müsait değildir.',
                ]);
            }

            // Gece sayısını hesapla
            $checkIn = Carbon::parse($validated['check_in']);

            $checkOut = Carbon::parse($validated['check_out']);

            $nights = (int) $checkIn->diffInDays($checkOut);

            if ($nights > 365) {

                throw ValidationException::withMessages([
                    'check_out' => 'En fazla 365 gece rezervasyon yapılabilir.',
                ]);
            }

            // Toplam fiyatı hesapla
            $totalPrice = round($nights * $room->price, 2);

            // Veritabanı tutar sınırını kontrol et
            if ($totalPrice > 99999999.99 || $totalPrice < 0) {

                throw ValidationException::withMessages([
                    'room' => 'Rezervasyon tutarı geçersiz.',
                ]);
            }

            // Rezervasyonu oluştur
            Reservation::create([

                'user_id' => auth()->id(),

                'room_id' => $room->id,

                'check_in' => $validated['check_in'],

                'check_out' => $validated['check_out'],

                'guests' => $validated['guests'],

                'total_price' => $totalPrice,

                'status' => 'pending',

            ]);

        }, 3);

        return redirect()
            ->route('reservations.index')
            ->with(
                'success',
                'Rezervasyonunuz başarıyla oluşturuldu. Yönetici onayı bekleniyor.'
            );
    }

    // Güvenli rezervasyon iptal işlemi
    public function cancel($id)
    {
        abort_unless(auth()->user()->isCustomer(), 403);

        $result = DB::transaction(function () use ($id) {

            // Rezervasyonu kilitle
            $reservation = Reservation::where(
                'user_id',
                auth()->id()
            )
                ->lockForUpdate()
                ->findOrFail($id);

            // Rezervasyon durumunu kontrol et
            if (!in_array(
                $reservation->status,
                ['pending', 'confirmed']
            )) {

                return [
                    'success' => false,
                    'message' => 'Bu rezervasyon iptal edilemez.',
                ];
            }

            // Giriş tarihini kontrol et
            if (
                Carbon::parse($reservation->check_in)
                    ->toDateString() <= now()->toDateString()
            ) {

                return [
                    'success' => false,
                    'message' => 'Giriş tarihi başlayan veya geçmiş rezervasyonlar iptal edilemez.',
                ];
            }

            // Başarılı ödeme kontrolü
            $paidPayment = Payment::where(
                'reservation_id',
                $reservation->id
            )
                ->where('status', 'paid')
                ->exists();

            if ($paidPayment) {

                return [
                    'success' => false,
                    'message' => 'Ödemesi tamamlanan rezervasyonlar doğrudan iptal edilemez. Otel yönetimiyle iletişime geçiniz.',
                ];
            }

            // Devam eden ödeme kontrolü
            $pendingPayment = Payment::where(
                'reservation_id',
                $reservation->id
            )
                ->where('status', 'pending')
                ->exists();

            if ($pendingPayment) {

                return [
                    'success' => false,
                    'message' => 'Ödeme işleminiz devam ediyor veya doğrulama bekliyor. Rezervasyon şu anda iptal edilemez.',
                ];
            }

            // Rezervasyonu iptal et
            $reservation->update([
                'status' => 'cancelled',
            ]);

            return [
                'success' => true,
                'message' => 'Rezervasyonunuz başarıyla iptal edildi.',
            ];

        }, 3);

        if (!$result['success']) {

            return redirect()
                ->route('reservations.index')
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('reservations.index')
            ->with('success', $result['message']);
    }
}