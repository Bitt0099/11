<?php

namespace App\Models;

use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'category_id',
        'user_id',
        'reporter_name',
        'reporter_nim',
        'reporter_email',
        'reporter_phone',
        'location',
        'description',
        'evidence_photo',
        'status',
        'priority',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->ticket_number)) {
                $prefix = 'TKT-' . date('Ymd') . '-';
                $todayCount = self::whereDate('created_at', today())->count() + 1;
                $model->ticket_number = $prefix . str_pad($todayCount, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function handlings()
    {
        return $this->hasMany(ComplaintHandling::class)->latest();
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'diajukan' => 'warning',
            'diproses' => 'info',
            'selesai' => 'success',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }

    public function getEvidencePhotoUrlAttribute(): ?string
    {
        return MediaStorageService::publicUrl($this->evidence_photo);
    }
}
