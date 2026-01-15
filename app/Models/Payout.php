<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Payout
 *
 * @property $id
 * @property $contact_id
 * @property $service_id
 * @property $currency_id
 * @property $date
 * @property $amount
 * @property $exchange_rate
 * @property $voucher
 * @property $status
 * @property $description
 * @property $created_at
 * @property $updated_at
 *
 * @property Contact $contact
 * @property Currency $currency
 * @property Service $service
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Payout extends Model
{
    use HasFactory;
    
    static $rules = [
		'contact_id' => 'required',
		'service_id' => 'required',
		'currency_id' => 'required',
        'date' => 'required',
		'status' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['contact_id','service_id','currency_id','date', 'amount','exchange_rate', 'voucher','status', 'description'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function contact()
    {
        return $this->hasOne('App\Models\Contact', 'id', 'contact_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function currency()
    {
        return $this->hasOne('App\Models\Currency', 'id', 'currency_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function service()
    {
        return $this->hasOne('App\Models\Service', 'id', 'service_id');
    }
    

}
