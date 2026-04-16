<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'user_id',
        'service_id',
        'appointment_date',
        'status',
    ];

    // Relación con usuario
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relación con servicio
    public function service() {
        return $this->belongsTo(Service::class);
    }

    // Relación con pago
    public function payment() {
        return $this->hasOne(Payment::class);
    }
}
