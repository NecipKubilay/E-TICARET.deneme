<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Iyzipay\Model\Address;
use Iyzipay\Model\BasketItem;
use Iyzipay\Model\BasketItemType;
use Iyzipay\Model\Buyer;
use Iyzipay\Model\Currency;
use Iyzipay\Model\Locale;
use Iyzipay\Model\PaymentCard;
use Iyzipay\Model\PaymentChannel;
use Iyzipay\Model\PaymentGroup;
use Iyzipay\Model\ThreedsInitialize;
use Iyzipay\Options;
use Iyzipay\Request\CreatePaymentRequest;

class PaymentController extends Controller
{
    /**
     * iyzico Options
     */
    private function getOptions(): Options
    {
        $options = new Options();
        $options->setApiKey(config('iyzico.api_key'));
        $options->setSecretKey(config('iyzico.secret_key'));
        $options->setBaseUrl(config('iyzico.base_url'));

        return $options;
    }

    /**
     * Ödeme sayfası
     */
    public function checkout(Order $order): View|RedirectResponse
    {
        // Kullanıcının kendi siparişi mi?
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Zaten ödendi mi?
        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order)
                ->with('info', 'Bu sipariş zaten ödenmiştir.');
        }

        return view('payment.checkout', compact('order'));
    }

    /**
     * Ödeme işlemi
     */
    public function process(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'card_holder_name' => 'required|string',
            'card_number' => 'required|string|size:16',
            'expire_month' => 'required|string|size:2',
            'expire_year' => 'required|string|size:4',
            'cvc' => 'required|string|size:3',
        ]);

        // Kullanıcının kendi siparişi mi?
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            // Conversation ID oluştur
            $conversationId = 'order_' . $order->id . '_' . time();

            // Payment kaydı oluştur
            $payment = Payment::create([
                'order_id' => $order->id,
                'conversation_id' => $conversationId,
                'amount' => $order->total_price,
                'status' => 'pending',
                'installment' => $request->installment ?? 1,
            ]);

            // ===== ÖDEME SİMÜLASYONU (iyzico API olmadan test için) =====
            // Test kartı kontrolü
            $isTestCardSuccess = $request->card_number === '5528790000000008';
            $isTestCardFailed = $request->card_number === '5406670000000009';

            if ($isTestCardSuccess) {
                // Başarılı ödeme simülasyonu
                $payment->update([
                    'payment_id' => 'sim_' . uniqid(),
                    'status' => 'success',
                    'payment_method' => 'credit_card',
                    'card_family' => 'Bonus',
                    'card_association' => 'Visa',
                ]);

                $order->update(['payment_status' => 'paid']);

                return redirect()->route('payment.success', $order)
                    ->with('success', 'Ödemeniz başarıyla tamamlandı!');

            } elseif ($isTestCardFailed) {
                // Başarısız ödeme simülasyonu
                $payment->update([
                    'status' => 'failed',
                    'error_message' => 'Yetersiz bakiye',
                ]);

                return redirect()->route('payment.failed', $order)
                    ->with('error', 'Kartınızda yetersiz bakiye var.');

            } else {
                // Diğer kartlar için başarılı kabul et
                $payment->update([
                    'payment_id' => 'sim_' . uniqid(),
                    'status' => 'success',
                    'payment_method' => 'credit_card',
                    'card_family' => 'World',
                    'card_association' => 'MasterCard',
                ]);

                $order->update(['payment_status' => 'paid']);

                return redirect()->route('payment.success', $order)
                    ->with('success', 'Ödemeniz başarıyla tamamlandı!');
            }

            /* 
            ===== GERÇEK iyzico ENTEGRASYONU (API anahtarları gerekli) =====

            // iyzico Payment Request
            $paymentRequest = new CreatePaymentRequest();
            $paymentRequest->setLocale(Locale::TR);
            $paymentRequest->setConversationId($conversationId);
            $paymentRequest->setPrice($order->total_price);
            $paymentRequest->setPaidPrice($order->total_price);
            $paymentRequest->setCurrency(Currency::TL);
            $paymentRequest->setInstallment($request->installment ?? 1);
            $paymentRequest->setBasketId($order->id);
            $paymentRequest->setPaymentChannel(PaymentChannel::WEB);
            $paymentRequest->setPaymentGroup(PaymentGroup::PRODUCT);
            $paymentRequest->setCallbackUrl(route('payment.callback'));

            // Kart bilgileri
            $paymentCard = new PaymentCard();
            $paymentCard->setCardHolderName($request->card_holder_name);
            $paymentCard->setCardNumber($request->card_number);
            $paymentCard->setExpireMonth($request->expire_month);
            $paymentCard->setExpireYear($request->expire_year);
            $paymentCard->setCvc($request->cvc);
            $paymentCard->setRegisterCard(0);
            $paymentRequest->setPaymentCard($paymentCard);

            // Alıcı bilgileri
            $buyer = new Buyer();
            $buyer->setId(auth()->id());
            $buyer->setName($order->user->first_name);
            $buyer->setSurname($order->user->last_name);
            $buyer->setEmail($order->user->email);
            $buyer->setIdentityNumber('11111111111');
            $buyer->setRegistrationAddress($order->address->address_line);
            $buyer->setCity($order->address->city);
            $buyer->setCountry('Turkey');
            $buyer->setZipCode($order->address->postal_code ?? '34000');
            $buyer->setIp($request->ip());
            $paymentRequest->setBuyer($buyer);

            // Teslimat adresi
            $shippingAddress = new Address();
            $shippingAddress->setContactName($order->user->first_name . ' ' . $order->user->last_name);
            $shippingAddress->setCity($order->address->city);
            $shippingAddress->setCountry('Turkey');
            $shippingAddress->setAddress($order->address->address_line);
            $shippingAddress->setZipCode($order->address->postal_code ?? '34000');
            $paymentRequest->setShippingAddress($shippingAddress);

            // Fatura adresi
            $billingAddress = new Address();
            $billingAddress->setContactName($order->user->first_name . ' ' . $order->user->last_name);
            $billingAddress->setCity($order->address->city);
            $billingAddress->setCountry('Turkey');
            $billingAddress->setAddress($order->address->address_line);
            $billingAddress->setZipCode($order->address->postal_code ?? '34000');
            $paymentRequest->setBillingAddress($billingAddress);

            // Sepet ürünleri
            $basketItems = [];
            foreach ($order->orderItems as $item) {
                $basketItem = new BasketItem();
                $basketItem->setId($item->product_id);
                $basketItem->setName($item->product->name);
                $basketItem->setCategory1('Ürünler');
                $basketItem->setItemType(BasketItemType::PHYSICAL);
                $basketItem->setPrice($item->price * $item->quantity);
                $basketItems[] = $basketItem;
            }
            $paymentRequest->setBasketItems($basketItems);

            // 3D Secure başlat
            $threedsInitialize = ThreedsInitialize::create($paymentRequest, $this->getOptions());

            if ($threedsInitialize->getStatus() == 'success') {
                return redirect()->away($threedsInitialize->getHtmlContent());
            } else {
                $payment->update([
                    'status' => 'failed',
                    'error_message' => $threedsInitialize->getErrorMessage(),
                ]);

                return redirect()->route('payment.failed', $order)
                    ->with('error', $threedsInitialize->getErrorMessage());
            }
            */

        } catch (\Exception $e) {
            return redirect()->route('payment.failed', $order)
                ->with('error', 'Ödeme işlemi sırasında bir hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * iyzico Callback
     */
    public function callback(Request $request): RedirectResponse
    {
        // Callback'ten gelen verileri işle
        // Bu kısım iyzico'nun döndüğü verilere göre düzenlenecek

        $conversationId = $request->conversationId;
        $payment = Payment::where('conversation_id', $conversationId)->first();

        if (!$payment) {
            return redirect()->route('home')->with('error', 'Ödeme bulunamadı.');
        }

        $order = $payment->order;

        // Ödeme başarılı mı kontrol et
        if ($request->status == 'success') {
            $payment->update([
                'payment_id' => $request->paymentId,
                'status' => 'success',
                'payment_method' => $request->cardType ?? 'credit_card',
                'card_family' => $request->cardFamily ?? null,
                'card_association' => $request->cardAssociation ?? null,
            ]);

            $order->update(['payment_status' => 'paid']);

            return redirect()->route('payment.success', $order);
        } else {
            $payment->update([
                'status' => 'failed',
                'error_message' => $request->errorMessage ?? 'Ödeme başarısız',
            ]);

            return redirect()->route('payment.failed', $order);
        }
    }

    /**
     * Başarılı ödeme sayfası
     */
    public function success(Order $order): View
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('payment.success', compact('order'));
    }

    /**
     * Başarısız ödeme sayfası
     */
    public function failed(Order $order): View
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('payment.failed', compact('order'));
    }
}
