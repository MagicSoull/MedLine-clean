<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    public const DOCTORS = [
        'Терапия' => ['Иванова Анна Олеговна', 'Соколов Артём Павлович'],
        'Кардиология' => ['Орлова Мария Сергеевна'],
        'Неврология' => ['Волков Илья Андреевич'],
    ];

    public const PAYMENTS = ['cash' => 'Наличные', 'card' => 'Банковская карта', 'insurance' => 'Полис ДМС'];

    public const STATUSES = [
        'new' => 'Новая',
        'confirmed' => 'Подтверждена',
        'completed' => 'Приём состоялся',
        'cancelled' => 'Отменена',
    ];

    protected $fillable = ['specialization', 'doctor', 'starts_at', 'reason', 'payment', 'status'];

    protected function casts(): array
    {
        return ['starts_at' => 'immutable_datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
