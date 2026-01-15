<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Service
 *
 * @property $id
 * @property $customer_id
 * @property $currency_id
 * @property $amount
 * @property $exchange_rate
 * @property $start_date
 * @property $due_date
 * @property $status
 * @property $comment
 * @property $created_at
 * @property $updated_at
 *
 * @property Contract[] $contracts
 * @property Currency $currency
 * @property Customer $customer
 * @property Payment[] $payments
 * @property Payout[] $payouts
 * @property Project[] $projects
 * @property Investigation[] $investigations
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Service extends Model
{
    
    use HasFactory;
    
    static $rules = [
		'customer_id' => 'required',
		'currency_id' => 'required',
		'amount' => 'required',
		'start_date' => 'required',
		'due_date' => 'required',
		'service_status_id' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['customer_id','currency_id','amount','exchange_rate','start_date','due_date','service_status_id', 'comment'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function service_status()
    {
        return $this->hasOne('App\Models\ServiceStatus', 'id', 'service_status_id');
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
    public function customer()
    {
        return $this->hasOne('App\Models\Customer', 'id', 'customer_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany('App\Models\Payment', 'service_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payouts()
    {
        return $this->hasMany('App\Models\Payout', 'service_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function projects()
    {
        return $this->hasMany('App\Models\Project', 'service_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function investigations()
    {
        return $this->hasMany('App\Models\Investigation', 'service_id', 'id');
    }
    

}
