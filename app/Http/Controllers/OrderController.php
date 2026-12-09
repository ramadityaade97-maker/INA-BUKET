<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Mail\OrderReceiptMail;
use App\Models\Order;
use App\Services\SiteContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function __construct(
        private readonly SiteContentService $content
    ) {}

    public function create(Request $request): View
    {
        $request->session()->forget('order_success');

        $products = $this->content->products(true);
        $selectedProduct = $request->query('produk');

        if (! $products->contains('slug', $selectedProduct)) {
            $selectedProduct = $products->first()['slug'] ?? null;
        }

        $settings = $this->content->settings();

        return view('order', [
            'products' => $products,
            'selectedProduct' => $selectedProduct,
            'budgets' => $settings['order_budgets'] ?? config('inabuket.order_budgets'),
            'quickNotes' => $settings['order_quick_notes'] ?? SiteContentService::DEFAULT_QUICK_NOTES,
            'whatsappNumber' => $this->content->whatsappNumber(),
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $product = $this->content->products(true)->firstWhere('slug', $request->validated('product'));

        abort_if($product === null, 422, 'Produk tidak ditemukan.');

        $order = Order::create([
            'order_code' => Order::generateCode(),
            'customer_name' => $request->validated('customer_name'),
            'whatsapp' => $request->validated('whatsapp'),
            'email' => $request->validated('email'),
            'product_slug' => $product['slug'],
            'product_name' => $product['name'],
            'quantity' => $request->validated('quantity'),
            'event_date' => $request->validated('event_date'),
            'budget' => $request->validated('budget'),
            'delivery_method' => $request->validated('delivery_method'),
            'address' => $request->validated('address'),
            'design_notes' => $request->validated('design_notes'),
            'status' => 'baru',
        ]);

        $whatsappUrl = $this->whatsappUrl($order);
        $receipt = $this->receiptData($order, $whatsappUrl);

        $emailQueued = $this->queueReceiptEmail($order, $receipt);

        $request->session()->put('order_success', $receipt + [
            'email' => $order->email,
            'email_sent' => $emailQueued,
        ]);

        return redirect()->route('order.success');
    }

    public function success(Request $request): View|RedirectResponse
    {
        $order = $request->session()->get('order_success');

        if (! $order) {
            return redirect()->route('order.create');
        }

        return view('order-success', [
            'order' => $order,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function receiptData(Order $order, string $whatsappUrl): array
    {
        return [
            'code' => $order->order_code,
            'name' => $order->customer_name,
            'product' => $order->product_name,
            'quantity' => $order->quantity,
            'event_date' => $order->event_date?->locale('id')->translatedFormat('d F Y'),
            'budget' => $order->budget ?: 'Belum ditentukan',
            'delivery' => $order->delivery_label,
            'address' => $order->address,
            'notes' => $order->design_notes,
            'whatsapp_url' => $whatsappUrl,
        ];
    }

    private function queueReceiptEmail(Order $order, array $receipt): bool
    {
        if (blank($order->email)) {
            return false;
        }

        $brandName = (string) $this->content->get('brand_name', 'Ina Buket');

        dispatch(function () use ($order, $receipt, $brandName): void {
            try {
                Mail::to($order->email)->send(
                    new OrderReceiptMail($order, $receipt, $brandName)
                );
            } catch (\Throwable $exception) {
                Log::warning('Gagal mengirim nota pesanan ke email pelanggan.', [
                    'order_code' => $order->order_code,
                    'email' => $order->email,
                    'error' => $exception->getMessage(),
                ]);
            }
        })->afterResponse();

        return true;
    }

    private function whatsappUrl(Order $order): string
    {
        $lines = [
            'Halo '.$this->content->get('brand_name', 'Ina Buket').', saya sudah mengisi form pemesanan.',
            '',
            'Kode pesanan: '.$order->order_code,
            'Nama: '.$order->customer_name,
            'Produk: '.$order->product_name.' ('.$order->quantity.' buket)',
        ];

        if ($order->event_date) {
            $lines[] = 'Tanggal acara: '.$order->event_date->locale('id')->translatedFormat('d F Y');
        }

        $lines[] = 'Anggaran: '.($order->budget ?: 'Belum ditentukan');
        $lines[] = 'Pengambilan: '.$order->delivery_label;

        if ($order->address) {
            $lines[] = 'Alamat: '.$order->address;
        }

        $lines[] = 'Detail desain: '.$order->design_notes;
        $lines[] = '';
        $lines[] = 'Mohon konfirmasi ketersediaan, harga final, dan jadwal pengerjaannya. Terima kasih.';

        return 'https://wa.me/'.$this->content->whatsappNumber().'?text='.rawurlencode(implode("\n", $lines));
    }
}
