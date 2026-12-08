<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'baru' => 'Baru',
        'dikonfirmasi' => 'Dikonfirmasi',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const DELIVERY_METHODS = [
        'pickup' => 'Ambil sendiri',
        'delivery' => 'Dikirim',
    ];

    protected $fillable = [
        'order_code',
        'customer_name',
        'whatsapp',
        'email',
        'product_slug',
        'product_name',
        'quantity',
        'event_date',
        'budget',
        'delivery_method',
        'address',
        'design_notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'quantity' => 'integer',
        ];
    }

    public static function generateCode(): string
    {
        do {
            $code = 'IB-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while (static::query()->where('order_code', $code)->exists());

        return $code;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getDeliveryLabelAttribute(): string
    {
        return self::DELIVERY_METHODS[$this->delivery_method] ?? ucfirst($this->delivery_method);
    }

    public function getWhatsappDisplayAttribute(): string
    {
        return str_starts_with($this->whatsapp, '62')
            ? '0'.substr($this->whatsapp, 2)
            : $this->whatsapp;
    }

    public function getWhatsappUrlAttribute(): string
    {
        $message = rawurlencode(
            "Halo {$this->customer_name}, saya dari Ina Buket. Saya ingin mengonfirmasi pesanan {$this->order_code} ({$this->product_name})."
        );

        return "https://wa.me/{$this->whatsapp}?text={$message}";
    }
}
