<?php

namespace App\Http\Requests;

use App\Models\Order;
use App\Services\SiteContentService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $whatsapp = preg_replace('/\D+/', '', (string) $this->input('whatsapp'));

        if (str_starts_with($whatsapp, '0')) {
            $whatsapp = '62'.substr($whatsapp, 1);
        } elseif (str_starts_with($whatsapp, '8')) {
            $whatsapp = '62'.$whatsapp;
        }

        $this->merge([
            'whatsapp' => $whatsapp,
        ]);
    }

    public function rules(): array
    {
        $productSlugs = app(SiteContentService::class)->products(true)->pluck('slug')->all();

        return [
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'whatsapp' => ['required', 'string', 'regex:/^62[0-9]{8,13}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'product' => ['required', 'string', Rule::in($productSlugs)],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'event_date' => ['nullable', 'date', 'after_or_equal:today', 'before:+2 years'],
            'budget' => ['nullable', 'string', 'max:60'],
            'delivery_method' => ['required', Rule::in(array_keys(Order::DELIVERY_METHODS))],
            'address' => ['nullable', 'required_if:delivery_method,delivery', 'string', 'max:500'],
            'design_notes' => ['required', 'string', 'min:10', 'max:2000'],
            'terms' => ['required', 'accepted'],
            'company_website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Nama kamu perlu diisi.',
            'customer_name.min' => 'Nama minimal 2 karakter.',
            'whatsapp.required' => 'Nomor WhatsApp perlu diisi.',
            'whatsapp.regex' => 'Format nomor WhatsApp belum valid. Contoh: 0812 3456 7890.',
            'product.required' => 'Pilih salah satu jenis buket.',
            'product.in' => 'Jenis buket yang dipilih tidak tersedia.',
            'quantity.min' => 'Jumlah buket minimal 1.',
            'event_date.after_or_equal' => 'Tanggal acara tidak boleh di masa lalu.',
            'delivery_method.required' => 'Pilih metode pengambilan atau pengiriman.',
            'address.required_if' => 'Alamat pengiriman perlu diisi jika memilih dikirim.',
            'design_notes.required' => 'Ceritakan desain buket yang kamu inginkan.',
            'design_notes.min' => 'Detail desain minimal 10 karakter agar admin dapat membantu.',
            'terms.accepted' => 'Kamu perlu menyetujui konfirmasi data sebelum mengirim pesanan.',
            'company_website.prohibited' => 'Pesanan tidak dapat diproses.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'nama',
            'whatsapp' => 'nomor WhatsApp',
            'email' => 'email',
            'product' => 'jenis buket',
            'quantity' => 'jumlah',
            'event_date' => 'tanggal acara',
            'budget' => 'anggaran',
            'delivery_method' => 'metode pengambilan',
            'address' => 'alamat',
            'design_notes' => 'detail desain',
            'terms' => 'persetujuan',
        ];
    }
}
