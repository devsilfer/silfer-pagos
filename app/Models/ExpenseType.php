<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseType extends Model
{
    use HasFactory;
    
    static $rules = [
    ];
    
    protected $perPage = 20;
    protected $fillable = ['name', 'description'];
    
    public function investigations()
    {
        return $this->hasOne('App\Models\Area', 'id', 'area_id');
    }

    public function payment_tags()
    {
        return $this->hasOne('App\Models\PaymentType', 'id', 'payment_type_id');
    }
}
