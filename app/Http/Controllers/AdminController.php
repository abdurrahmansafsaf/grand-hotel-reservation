<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\User;
use App\Models\Reservation;

class AdminController extends Controller
{
    public function dashboard()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        // Oda istatistikleri
        $totalRooms = Room::count();

        $availableRooms = Room::where(
            'status', 'available'
        )->count();

        $maintenanceRooms = Room::where(
            'status', 'maintenance'
        )->count();

        // Toplam müşteri
        $totalCustomers = User::where(
            'role', 'customer'
        )->count();

        // Rezervasyon istatistikleri
        $totalReservations = Reservation::count();

        $pendingReservations = Reservation::where(
            'status', 'pending'
        )->count();

        $confirmedReservations = Reservation::where(
            'status', 'confirmed'
        )->count();

        $rejectedReservations = Reservation::where(
            'status', 'rejected'
        )->count();

        $cancelledReservations = Reservation::where(
            'status', 'cancelled'
        )->count();

        $completedReservations = Reservation::where(
            'status', 'completed'
        )->count();

        // Tamamlanan rezervasyonların toplam tutarı
        $totalRevenue = Reservation::where(
            'status', 'completed'
        )->sum('total_price');

        // Onaylanan rezervasyonların beklenen geliri
        $expectedRevenue = Reservation::where(
            'status', 'confirmed'
        )->sum('total_price');

        // Son eklenen 5 oda
        $latestRooms = Room::with('roomType')
            ->latest('id')
            ->take(5)
            ->get();

        // Son 5 rezervasyon
        $latestReservations = Reservation::with([
            'user',
            'room.roomType'
        ])
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRooms',
            'availableRooms',
            'maintenanceRooms',
            'totalCustomers',
            'totalReservations',
            'pendingReservations',
            'confirmedReservations',
            'rejectedReservations',
            'cancelledReservations',
            'completedReservations',
            'totalRevenue',
            'expectedRevenue',
            'latestRooms',
            'latestReservations'
        ));
    }
}