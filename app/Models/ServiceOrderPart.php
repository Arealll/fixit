<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOrderPart extends Model
{
    protected $fillable = ['service_order_id', 'sparepart_id', 'qty', 'price_at_time'];

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class);
    }

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }
}
