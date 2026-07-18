<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['service_order_id', 'rating', 'comment'];

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }
}
