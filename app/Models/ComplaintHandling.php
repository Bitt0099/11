<?php

namespace App\Models;

use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintHandling extends Model
{
    use HasFactory;

    protected $fillable = [
        'complaint_id',
        'user_id',
        'previous_status',
        'current_status',
        'handling_notes',
        'action_photo',
    ];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getActionPhotoUrlAttribute(): ?string
    {
        return MediaStorageService::publicUrl($this->action_photo);
    }
}
