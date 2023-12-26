<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function parentService()
    {
        return $this->belongsTo(ParentService::class);
    }
    // Inside the Service model
    public function parentServicemodel()
    {
    
        return $this->hasMany(ParentService::class, 'service_id', 'id');
    }

   
}
