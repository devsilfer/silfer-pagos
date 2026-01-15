<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Payment
 *
 * @property $id
 * @property $service_id
 * @property $payment_type_id
 * @property $currency_id
 * @property $code
 * @property $datetime
 * @property $amount
 * @property $exchange_rate
 * @property $status
 * @property $voucher
 * @property $created_at
 * @property $updated_at
 *
 * @property Currency $currency
 * @property Deposit[] $deposits
 * @property PaymentType $paymentType
 * @property Service $service
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Payment extends Model
{
    use HasFactory;
    
    static $rules = [
		'service_id' => 'required',
		'payment_type_id' => 'required',
		'currency_id' => 'required',
		'code' => 'required',
		'datetime' => 'required',
		'amount' => 'required',
		'exchange_rate' => 'required',
		'status' => 'required',
		'voucher' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['service_id','payment_type_id','currency_id','code','invoice_number','datetime','amount','exchange_rate','status','voucher','refund','description'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function currency()
    {
        return $this->hasOne('App\Models\Currency', 'id', 'currency_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function deposits()
    {
        return $this->hasMany('App\Models\Deposit', 'payment_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function paymentType()
    {
        return $this->hasOne('App\Models\PaymentType', 'id', 'payment_type_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function service()
    {
        return $this->hasOne('App\Models\Service', 'id', 'service_id');
    }
    

}
