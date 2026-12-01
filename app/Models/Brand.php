<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasUniqueSlug;

    public const DISTRICTS = [
        'Ampara', 'Anuradhapura', 'Badulla', 'Batticaloa', 'Colombo',
        'Galle', 'Gampaha', 'Hambantota', 'Jaffna', 'Kalutara',
        'Kandy', 'Kegalle', 'Kilinochchi', 'Kurunegala', 'Mannar',
        'Matale', 'Matara', 'Monaragala', 'Mullaitivu', 'Nuwara Eliya',
        'Polonnaruwa', 'Puttalam', 'Ratnapura', 'Trincomalee', 'Vavuniya',
    ];

    protected $casts = [
        'target_markets' => 'array',
        'shipping_methods' => 'array',
        'certifications' => 'array',
        'certificate_files' => 'array',
        'gallery' => 'array',
        'accepts_bulk' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    protected $fillable = [
        'user_id', 'name', 'slug', 'description', 'country', 'district',
        'address', 'contact_phone', 'website', 'logo_path',
    ];

    protected static function booted(): void
    {
        static::created(function (Brand $brand) {
            if (($brand->status ?? '') !== 'pending') {
                return;
            }

            try {
                $shop = config('mail.from.address');
                if ($shop) {
                    \Illuminate\Support\Facades\Mail::to($shop)->send(new \App\Mail\NewBrandApplicationMail($brand));
                }
                if ($brand->user?->email) {
                    \Illuminate\Support\Facades\Mail::to($brand->user->email)->send(new \App\Mail\BrandReceivedMail($brand));
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Brand application email failed: '.$e->getMessage());
            }
        });
    }

    public function messages(): HasMany
    {
        return $this->hasMany(BrandMessage::class)->orderBy('id');
    }

    public function isApproved(): bool
    {
        return ($this->status ?? 'approved') === 'approved';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}