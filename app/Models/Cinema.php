<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cinema extends Model
{
    // 4 cụm rạp: key lưu trong DB => tên hiển thị + màu nhãn
    public const BRANDS = [
        'CGV' => ['name' => 'CGV', 'color' => '#e71a0f'],
        'Lotte' => ['name' => 'Lotte Cinema', 'color' => '#9b1c31'],
        'Beta' => ['name' => 'Beta Cinemas', 'color' => '#1976d2'],
        'Cinestar' => ['name' => 'Cinestar', 'color' => '#6f42c1'],
    ];

    protected $fillable = ['brand', 'name', 'city_id', 'address', 'latitude', 'longitude', 'phone'];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function getBrandNameAttribute(): string
    {
        return self::BRANDS[$this->brand]['name'] ?? $this->brand;
    }

    public function getBrandColorAttribute(): string
    {
        return self::BRANDS[$this->brand]['color'] ?? '#6c757d';
    }

    // Có tọa độ thì dùng tọa độ, không thì tìm theo tên + địa chỉ
    public function getMapQueryAttribute(): string
    {
        if ($this->latitude !== null && $this->longitude !== null) {
            return $this->latitude.','.$this->longitude;
        }

        return $this->name.', '.$this->address;
    }

    // Link nhúng bản đồ (iframe), không cần API key
    public function getMapEmbedUrlAttribute(): string
    {
        return 'https://www.google.com/maps?q='.rawurlencode($this->map_query).'&hl=vi&z=16&output=embed';
    }

    // Mở Google Maps chỉ đường tới rạp
    public function getDirectionsUrlAttribute(): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($this->map_query);
    }

    // Mở Google Maps xem vị trí
    public function getMapUrlAttribute(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->map_query);
    }
}
