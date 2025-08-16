<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'room', 'gender', 'race', 'checkin_time', 'service',
        'total_amount', 'discount_amount', 'payment_type',
        'payment_remark', 'outlet', 'user_id'
    ];
}
