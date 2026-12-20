<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'brand_name',
        'phone',
        'logo',
        'email',
        'address',
        'hours_monday',
        'hours_weekday',
        'hours_weekend',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'brand_name' => 'Lensa Studio',
        'phone' => '6281234567890',
        'email' => 'halo@lensastudio.com',
        'address' => 'Jl. Kemang Timur No. 28, Mampang Prapatan, Jakarta Selatan 12730',
        'hours_monday' => 'Tutup (Maintenance Studio)',
        'hours_weekday' => '09.00 – 18.00 WIB',
        'hours_weekend' => '08.00 – 19.00 WIB',
    ];
}
