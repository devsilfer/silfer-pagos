<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PaymentType
 *
 * @property $id
 * @property $payment_tag_id
 * @property $name
 * @property $created_at
 * @property $updated_at
 *
 * @property Payment[] $payments
 * @property PaymentTag $paymentTag
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PaymentType extends Model
{
    use HasFactory;
    
    static $rules = [
		'payment_tag_id' => 'required',
		'name' => 'required',
    ];

    protected $perPage = 20;

    protected $fillable = ['payment_tag_id','name'];

    public function payments()
    {
        return $this->hasMany('App\Models\Payment', 'payment_type_id', 'id');
    }
    
    public function paymentTag()
    {
        return $this->hasOne('App\Models\PaymentTag', 'id', 'payment_tag_id');
    }
    
    public function expenses()
    {
        return $this->hasMany('App\Models\Expense', 'payment_type_id', 'id');
    }
}
