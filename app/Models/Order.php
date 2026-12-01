<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_SHIPPING = 'shipping';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Chờ xử lý',
        self::STATUS_CONFIRMED => 'Đã xác nhận',
        self::STATUS_SHIPPING => 'Đang giao',
        self::STATUS_COMPLETED => 'Hoàn thành',
        self::STATUS_CANCELLED => 'Đã hủy',
    ];

    /**
     * Chỉ những bước chuyển trạng thái dưới đây là hợp lệ.
     *
     * @var array<string, list<string>>
     */
    public const TRANSITIONS = [
        self::STATUS_PENDING => [self::STATUS_CONFIRMED, self::STATUS_CANCELLED],
        self::STATUS_CONFIRMED => [self::STATUS_SHIPPING, self::STATUS_CANCELLED],
        self::STATUS_SHIPPING => [self::STATUS_COMPLETED],
        self::STATUS_COMPLETED => [],
        self::STATUS_CANCELLED => [],
    ];

    public const PAYMENT_COD = 'cod';

    public const PAYMENT_BANK = 'bank';

    public const PAYMENT_LABELS = [
        self::PAYMENT_COD => 'Thanh toán khi nhận hàng (COD)',
        self::PAYMENT_BANK => 'Chuyển khoản ngân hàng',
    ];

    /**
     * Phí vận chuyển cố định, miễn phí từ 1.000.000 đ.
     */
    public const SHIPPING_FEE = 30000;

    public const FREE_SHIPPING_FROM = 1000000;

    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'address',
        'note',
        'total',
        'shipping_fee',
        'payment_method',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function shippingFeeFor(float $subtotal): float
    {
        return $subtotal >= self::FREE_SHIPPING_FROM ? 0.0 : (float) self::SHIPPING_FEE;
    }

    public function getCodeAttribute(): string
    {
        return 'DH'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->items->sum('subtotal');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_LABELS[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Các trạng thái được phép chuyển tới từ trạng thái hiện tại.
     *
     * @return array<string, string>
     */
    public function nextStatuses(): array
    {
        $allowed = self::TRANSITIONS[$this->status] ?? [];

        return collect($allowed)
            ->mapWithKeys(fn (string $status): array => [$status => self::STATUS_LABELS[$status]])
            ->all();
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, self::TRANSITIONS[$this->status] ?? [], true);
    }

    public function getCanBeCancelledAttribute(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Hoàn lại số lượng vào kho khi đơn bị hủy.
     */
    public function restoreStock(): void
    {
        foreach ($this->items as $item) {
            Product::whereKey($item->product_id)->increment('quantity', $item->qty);
        }
    }
}
