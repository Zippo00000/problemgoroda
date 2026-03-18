<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    public const STATUS_NEW = 'Новая';
    public const STATUS_RESOLVED = 'Решена';
    public const STATUS_REJECTED = 'Отклонена';

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'status',
        'photo_before',
        'photo_after',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'fio' => 'Неизвестный пользователь',
        ]);
    }

    public function category()
    {
        return $this->belongsTo(Category::class)->withDefault([
            'name' => 'Без категории',
        ]);
    }

    public function scopeResolved($query)
    {
        return $query->where('status', self::STATUS_RESOLVED);
    }
}
