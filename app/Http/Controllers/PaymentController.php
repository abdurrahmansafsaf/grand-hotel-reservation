<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use Iyzipay\Options;
use Iyzipay\Model\Locale;
use Iyzipay\Model\Currency;
use Iyzipay\Model\PaymentGroup;
use Iyzipay\Model\Buyer;
use Iyzipay\Model\Address;
use Iyzipay\Model\BasketItem;
use Iyzipay\Model\BasketItemType;
use Iyzipay\Model\CheckoutFormInitialize;
use Iyzipay\Model\CheckoutForm;
use Iyzipay\Request\CreateCheckoutFormInitializeRequest;
use Iyzipay\Request\RetrieveCheckoutFormRequest;

class PaymentController extends Controller
{
    // iyzico bağlantı ayarları
    private function options(): Options
    {
        abort_unless(
            config('iyzico.base_url') ===
            'https://sandbox-api.iyzipay.com',
            503,
            'Sadece Sandbox ortamına izin verilir.'
        );

        $options = new Options();

        $options->setApiKey(
            config('iyzico.api_key')
        );

        $options->setSecretKey(
            config('iyzico.secret_key')
        );

        $options->setBaseUrl(
            config('iyzico.base_url')
        );

        return $options;
    }

    // Ödeme başlatma
    public function start(Request $request, $id)
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->isCustomer(),
            403
        );

        $user = auth()->user();

        $payment = DB::transaction(function () use ($id, $user) {

            $reservation = Reservation::where('user_id', $user->id)
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                $reservation->status === 'confirmed',
                422,
                'Rezervasyon henüz onaylanmamış.'
            );

            // Çıkış tarihi geçmiş rezervasyonlar da ödenebilir.

            abort_if(
                $reservation->total_price <= 0,
                422,
                'Geçersiz ödeme tutarı.'
            );

            $existingPayment = Payment::where(
                'reservation_id',
                $reservation->id
            )
                ->whereIn('status', ['paid', 'pending'])
                ->exists();

            abort_if(
                $existingPayment,
                409,
                'Bu rezervasyon için mevcut bir ödeme işlemi var.'
            );

            return Payment::create([

                'reservation_id' => $reservation->id,

                'user_id' => $user->id,

                'amount' => $reservation->total_price,

                'currency' => 'TRY',

                'payment_method' => 'iyzico',

                'conversation_id' => (string) Str::uuid(),

                'status' => 'pending',

            ]);

        });

        try {

            $iyzicoRequest =
                new CreateCheckoutFormInitializeRequest();

            $iyzicoRequest->setLocale(Locale::TR);

            $iyzicoRequest->setConversationId(
                $payment->conversation_id
            );

            $iyzicoRequest->setPrice(
                $payment->amount
            );

            $iyzicoRequest->setPaidPrice(
                $payment->amount
            );

            $iyzicoRequest->setCurrency(Currency::TL);

            $iyzicoRequest->setBasketId(
                'RES-' . $payment->reservation_id
            );

            $iyzicoRequest->setPaymentGroup(
                PaymentGroup::PRODUCT
            );

            $iyzicoRequest->setCallbackUrl(
                route('payments.callback')
            );

            $iyzicoRequest->setEnabledInstallments([1]);

            // Sandbox için örnek müşteri bilgileri
            $buyer = new Buyer();

            $buyer->setId((string) $user->id);

            $buyer->setName('Test');

            $buyer->setSurname('Musteri');

            $buyer->setGsmNumber('+905350000000');

            $buyer->setEmail('test@example.com');

            $buyer->setIdentityNumber('74300864791');

            $buyer->setRegistrationAddress(
                'Sandbox Test Adresi'
            );

            $buyer->setIp($request->ip());

            $buyer->setCity('Istanbul');

            $buyer->setCountry('Turkey');

            $buyer->setZipCode('34000');

            $iyzicoRequest->setBuyer($buyer);

            // Test fatura adresi
            $address = new Address();

            $address->setContactName('Test Musteri');

            $address->setCity('Istanbul');

            $address->setCountry('Turkey');

            $address->setAddress('Sandbox Test Adresi');

            $address->setZipCode('34000');

            $iyzicoRequest->setBillingAddress($address);

            $iyzicoRequest->setShippingAddress($address);

            // Rezervasyon ödeme bilgileri
            $item = new BasketItem();

            $item->setId(
                'RES-' . $payment->reservation_id
            );

            $item->setName('Otel Rezervasyonu');

            $item->setCategory1('Konaklama');

            $item->setItemType(BasketItemType::VIRTUAL);

            $item->setPrice($payment->amount);

            $iyzicoRequest->setBasketItems([$item]);

            // iyzico ödeme formunu oluştur
            $checkout = CheckoutFormInitialize::create(
                $iyzicoRequest,
                $this->options()
            );

            if ($checkout->getStatus() !== 'success') {

                $payment->update([

                    'status' => 'failed',

                    'error_message' =>
                        $checkout->getErrorMessage(),

                ]);

                return back()->with(
                    'error',
                    'Ödeme formu oluşturulamadı.'
                );
            }

            $token = $checkout->getToken();

            $signature = hash_hmac(
                'sha256',
                $payment->conversation_id . ':' . $token,
                config('iyzico.secret_key')
            );

            if (
                !$token ||
                !hash_equals(
                    $signature,
                    (string) $checkout->getSignature()
                )
            ) {
                $payment->update([
                    'error_message' =>
                        'Ödeme formu doğrulanamadı.'
                ]);

                return back()->with(
                    'error',
                    'Ödeme güvenlik kontrolü başarısız.'
                );
            }

            $payment->update([

                'token' => $token,

            ]);

            $url = $checkout->getPaymentPageUrl();
            $parts = parse_url((string) $url);

            if (!is_array($parts) ||
                ($parts['scheme'] ?? '') !== 'https' ||
                !in_array(strtolower($parts['host'] ?? ''), [
                    'sandbox-cpp.iyzipay.com',
                    'sandbox-ode.iyzico.com',
                    'sandbox-cpp.iyzico.com',
                ], true) ||
                isset($parts['user']) ||
                isset($parts['pass'])) {

                $payment->update([
                    'error_message' =>
                        'Odeme sayfasi adresi dogrulanamadi.'
                ]);

                return back()->with(
                    'error',
                    'Ödeme sayfası adresi doğrulanamadı.'
                );
            }

            return redirect()->away($url);

        } catch (\Throwable $e) {

            $payment->update([

                'error_message' =>
                    'Ödeme başlatılırken bağlantı hatası oluştu.',

            ]);

            return back()->with(
                'error',
                'Ödeme işlemi doğrulanamadı. Yöneticiye başvurun.'
            );
        }
    }

    // iyzico ödeme sonucu
    public function callback(Request $request)
    {
        $token = $request->input('token');

        abort_unless(
            is_string($token) &&
            strlen($token) > 0 &&
            strlen($token) <= 191,
            400,
            'Geçersiz ödeme anahtarı.'
        );

        $payment = Payment::where('token', $token)
            ->firstOrFail();

        $result = $this->verifyPayment($payment);

        return redirect()->route('reservations.index')
            ->with($result['type'], $result['message']);
    }

    // Otomatik ödeme kontrol sistemi
    public function reconcilePending(): array
    {
        $counts = [
            'checked' => 0,
            'paid' => 0,
            'failed' => 0,
            'pending' => 0,
            'skipped' => 0
        ];

        Payment::where('status', 'pending')
            ->chunkById(50, function ($payments) use (&$counts) {

                foreach ($payments as $payment) {

                    if (!$payment->token) {

                        $counts['skipped']++;

                        continue;
                    }

                    $this->verifyPayment($payment);

                    $counts['checked']++;

                    $status = $payment->fresh()->status;

                    if (isset($counts[$status])) {

                        $counts[$status]++;
                    }
                }
            });

        return $counts;
    }

    // Ödeme doğrulama
    private function verifyPayment(Payment $payment): array
    {
        $token = $payment->token;

        if ($payment->status === 'paid') {

            return [
                'type' => 'success',
                'message' => 'Ödeme zaten kaydedilmiş.'
            ];
        }

        try {

            $retrieveRequest =
                new RetrieveCheckoutFormRequest();

            $retrieveRequest->setLocale(Locale::TR);

            $retrieveRequest->setConversationId(
                $payment->conversation_id
            );

            $retrieveRequest->setToken($token);

            $checkout = CheckoutForm::retrieve(
                $retrieveRequest,
                $this->options()
            );

            $signatureData = [

                $checkout->getPaymentStatus(),

                $checkout->getPaymentId(),

                $checkout->getCurrency(),

                $checkout->getBasketId(),

                $checkout->getConversationId(),

                $checkout->getPaidPrice(),

                $checkout->getPrice(),

                $checkout->getToken(),

            ];

            $signature = hash_hmac(
                'sha256',
                implode(':', $signatureData),
                config('iyzico.secret_key')
            );

            if (
                !hash_equals(
                    $signature,
                    (string) $checkout->getSignature()
                ) ||
                $checkout->getConversationId() !==
                    $payment->conversation_id ||
                $checkout->getToken() !== $token
            ) {

                return [
                    'type' => 'error',
                    'message' => 'Ödeme sonucu doğrulanamadı.'
                ];
            }

            $success =

                $checkout->getStatus() === 'success' &&

                $checkout->getPaymentStatus() === 'SUCCESS' &&

                (int) $checkout->getFraudStatus() === 1 &&

                $checkout->getCurrency() === 'TRY' &&

                $checkout->getBasketId() ===
                    'RES-' . $payment->reservation_id &&

                (int) round($checkout->getPaidPrice() * 100) ===
                    (int) round($payment->amount * 100) &&

                (int) round($checkout->getPrice() * 100) ===
                    (int) round($payment->amount * 100) &&

                !empty($checkout->getPaymentId());

            if ($success) {

                DB::transaction(function () use (
                    $payment,
                    $checkout
                ) {

                    $reservation = Reservation::lockForUpdate()
                        ->findOrFail($payment->reservation_id);

                    $lockedPayment = Payment::lockForUpdate()
                        ->findOrFail($payment->id);

                    if ($lockedPayment->status === 'paid') {

                        return;
                    }

                    $lockedPayment->update([

                        'payment_id' =>
                            $checkout->getPaymentId(),

                        'status' => 'paid',

                        'paid_at' => now(),

                        'error_message' =>
                            $reservation->status !== 'confirmed'
                            ? 'Rezervasyon durumu değişmiş. Yönetici kontrolü gerekli.'
                            : null,

                    ]);

                });

                return [
                    'type' => 'success',
                    'message' => 'Test ödemeniz başarıyla kaydedildi.'
                ];
            }

            if (
                $checkout->getStatus() === 'success' &&
                $checkout->getPaymentStatus() === 'FAILURE'
            ) {

                Payment::where('id', $payment->id)
                    ->where('status', 'pending')
                    ->update([

                        'status' => 'failed',

                        'error_message' =>
                            'Ödeme başarısız.',

                    ]);

                return [
                    'type' => 'error',
                    'message' => 'Ödeme başarısız.'
                ];
            }

            return [
                'type' => 'error',
                'message' => 'Ödeme tamamlanmadı veya doğrulama bekliyor.'
            ];

        } catch (\Throwable $e) {

            return [
                'type' => 'error',
                'message' => 'Ödeme sonucu sorgulanamadı. Yöneticiye başvurun.'
            ];
        }
    }
}