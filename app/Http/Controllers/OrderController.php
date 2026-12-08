<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class OrderController extends Controller
{
    public function create(Request $request): View
    {
        $request->session()->forget('order_success');

        $products = $this->products();
        $selectedProduct = $request->query('produk');

        if (! $products->contains('slug', $selectedProduct)) {
            $selectedProduct = $products->first()['slug'] ?? null;
        }

        return view('order', [
            'products' => $products,
            'selectedProduct' => $selectedProduct,
            'budgets' => config('inabuket.order_budgets'),
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $product = $this->products()->firstWhere('slug', $request->validated('product'));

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

        $request->session()->put('order_success', [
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
     * Data produk yang dipakai form dan ringkasan.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function products(): Collection
    {
        return collect(config('inabuket.products'))->map(fn (array $product): array => [
            ...$product,
            'image_url' => asset('images/'.$product['image']),
            'price_label' => $product['price']
                ? 'Rp '.number_format((int) $product['price'], 0, ',', '.')
                : 'Harga menyesuaikan',
        ]);
    }

    private function whatsappUrl(Order $order): string
    {
        $lines = [
            'Halo Ina Buket, saya sudah mengisi form pemesanan.',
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

        $number = preg_replace('/\D+/', '', (string) config('inabuket.whatsapp'));

        return 'https://wa.me/'.$number.'?text='.rawurlencode(implode("\n", $lines));
    }
}
