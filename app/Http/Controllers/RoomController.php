<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    // Ana sayfa ve müsait oda arama
    public function index(Request $request)
    {
        $query = Room::with('roomType')
            ->orderBy('room_number');

        $searched = $request->hasAny([
            'check_in',
            'check_out',
            'guests'
        ]);

        if ($searched) {

            $validated = $request->validate([

                'check_in' => 'required|date_format:Y-m-d|after_or_equal:today',

                'check_out' => 'required|date_format:Y-m-d|after:check_in',

                'guests' => 'required|integer|min:1'

            ], [

                'check_in.required' => 'Giriş tarihi seçiniz.',
                'check_in.date_format' => 'Geçerli bir giriş tarihi seçiniz.',
                'check_in.after_or_equal' => 'Giriş tarihi geçmiş bir tarih olamaz.',

                'check_out.required' => 'Çıkış tarihi seçiniz.',
                'check_out.date_format' => 'Geçerli bir çıkış tarihi seçiniz.',
                'check_out.after' => 'Çıkış tarihi giriş tarihinden sonra olmalıdır.',

                'guests.required' => 'Misafir sayısını seçiniz.',
                'guests.integer' => 'Geçerli bir misafir sayısı giriniz.',
                'guests.min' => 'En az bir misafir seçiniz.'

            ]);

            // Sadece hizmete açık odalar
            $query->where('status', 'available');

            // Misafir sayısına uygun odalar
            $query->whereHas('roomType', function ($q) use ($validated) {

                $q->where('capacity', '>=', $validated['guests']);

            });

            // Seçilen tarihlerde rezervasyonu olmayan odalar
            $query->whereDoesntHave('reservations', function ($q) use ($validated) {

                $q->whereIn('status', ['pending', 'confirmed'])
                    ->where('check_in', '<', $validated['check_out'])
                    ->where('check_out', '>', $validated['check_in']);

            });
        }

        $rooms = $query->get();

        return view('home', compact(
            'rooms',
            'searched'
        ));
    }

    // Oda detayları
    public function show($id)
    {
        $room = Room::with('roomType')
            ->findOrFail($id);

        return view('rooms.show', compact('room'));
    }

    // Oda yönetim paneli
    public function manage()
    {
        $rooms = Room::with('roomType')
            ->orderBy('room_number')
            ->get();

        return view('rooms.manage', compact('rooms'));
    }

    // Oda ekleme formu
    public function create()
    {
        $roomTypes = RoomType::all();

        return view('rooms.create', compact('roomTypes'));
    }

    // Oda kaydetme
    public function store(Request $request)
    {
        $validated = $request->validate([

            'room_type_id' => 'required|exists:room_types,id',

            'room_number' => 'required|string|max:20|unique:rooms,room_number',

            'price' => 'required|numeric|min:0|max:99999999.99',

            'status' => 'required|in:available,maintenance',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'

        ], $this->validationMessages());

        $imagePath = null;

        unset($validated['image']);

        // Fotoğraf yükleme
        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')
                ->store('rooms', 'public');

            if (!$imagePath) {

                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => 'Fotoğraf kaydedilemedi.'
                    ]);
            }

            $validated['image'] = $imagePath;
        }

        try {

            Room::create($validated);

        } catch (\Throwable $e) {

            $this->deleteRoomImage($imagePath);

            throw $e;
        }

        return redirect()
            ->route('rooms.manage')
            ->with('success', 'Yeni oda başarıyla eklendi.');
    }

    // Oda düzenleme formu
    public function edit($id)
    {
        $room = Room::findOrFail($id);

        $roomTypes = RoomType::all();

        return view('rooms.edit', compact(
            'room',
            'roomTypes'
        ));
    }

    // Oda güncelleme
    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $validated = $request->validate([

            'room_type_id' => 'required|exists:room_types,id',

            'room_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('rooms', 'room_number')
                    ->ignore($room->id)
            ],

            'price' => 'required|numeric|min:0|max:99999999.99',

            'status' => 'required|in:available,maintenance',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'

        ], $this->validationMessages());

        unset($validated['image']);

        $newImage = null;

        // Yeni fotoğraf seçildiyse kaydet
        if ($request->hasFile('image')) {

            $newImage = $request->file('image')
                ->store('rooms', 'public');

            if (!$newImage) {

                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => 'Yeni fotoğraf kaydedilemedi.'
                    ]);
            }

            $validated['image'] = $newImage;
        }

        try {

            $oldImage = DB::transaction(function () use ($id, $validated) {

                $room = Room::lockForUpdate()->findOrFail($id);

                $oldImage = $room->image;

                $room->update($validated);

                return $oldImage;

            }, 3);

        } catch (\Throwable $e) {

            $this->deleteRoomImage($newImage);

            throw $e;
        }

        // Güncelleme başarılıysa eski fotoğrafı sil
        if ($newImage && $oldImage !== $newImage) {

            $this->deleteRoomImage($oldImage);
        }

        return redirect()
            ->route('rooms.manage')
            ->with('success', 'Oda başarıyla güncellendi.');
    }

    // Oda silme
    public function destroy($id)
    {
        $result = DB::transaction(function () use ($id) {

            $room = Room::lockForUpdate()->findOrFail($id);

            // Rezervasyon geçmişi olan odalar silinemez
            if ($room->reservations()->exists()) {

                return [
                    'deleted' => false,
                    'image' => null
                ];
            }

            $image = $room->image;

            $room->delete();

            return [
                'deleted' => true,
                'image' => $image
            ];

        }, 3);

        if (!$result['deleted']) {

            return redirect()
                ->route('rooms.manage')
                ->with(
                    'error',
                    'Bu odaya ait rezervasyon kayıtları bulunduğu için oda silinemez.'
                );
        }

        // Veritabanından silme başarılıysa fotoğrafı sil
        $this->deleteRoomImage($result['image']);

        return redirect()
            ->route('rooms.manage')
            ->with('success', 'Oda başarıyla silindi.');
    }

    // Kullanılmayan oda fotoğrafını silme
    private function deleteRoomImage(?string $path): void
    {
        if (!$path || !preg_match(
            '#^rooms/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$#i',
            $path
        )) {
            return;
        }

        // Başka bir oda aynı fotoğrafı kullanıyorsa silme
        if (Room::where('image', $path)->exists()) {
            return;
        }

        try {

            Storage::disk('public')->delete($path);

        } catch (\Throwable $e) {

            report($e);
        }
    }

    // Türkçe doğrulama mesajları
    private function validationMessages()
    {
        return [

            'room_type_id.required' => 'Oda türü seçiniz.',

            'room_type_id.exists' => 'Geçersiz oda türü.',

            'room_number.required' => 'Oda numarası giriniz.',

            'room_number.unique' => 'Bu oda numarası zaten mevcut.',

            'room_number.max' => 'Oda numarası en fazla 20 karakter olabilir.',

            'price.required' => 'Oda fiyatını giriniz.',

            'price.numeric' => 'Fiyat sayısal olmalıdır.',

            'price.min' => 'Fiyat negatif olamaz.',

            'price.max' => 'Girilen fiyat çok yüksek.',

            'status.required' => 'Oda durumunu seçiniz.',

            'status.in' => 'Geçersiz oda durumu.',

            'image.image' => 'Yüklenen dosya bir fotoğraf olmalıdır.',

            'image.mimes' => 'Sadece JPG, JPEG, PNG ve WEBP yükleyebilirsiniz.',

            'image.max' => 'Fotoğraf boyutu en fazla 2 MB olabilir.',

            'image.uploaded' => 'Fotoğraf yüklenemedi.'

        ];
    }
}