<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Invoice
 *
 * @property $id
 * @property $conformity_id
 * @property $currency_id
 * @property $code
 * @property $amount
 * @property $exchange_rate
 * @property $delivery_date
 * @property $expiration_date
 * @property $amount_paid
 * @property $deduction_amount
 * @property $retention_amount
 * @property $link
 * @property $created_at
 * @property $updated_at
 *
 * @property Conformity $conformity
 * @property Currency $currency
 * @property Deposit[] $deposits
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Invoice extends Model
{
    use HasFactory;
    
    static $rules = [
		'project_id' => 'required',
		'currency_id' => 'required',
		'code' => 'required',
		'amount' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = [
        'project_id',
        'currency_id',
        'code',
        'amount',
        'exchange_rate',
        'delivery_date',
        'expiration_date',
        'amount_paid',
        'deduction_amount',
        'retention_amount',
        'link',
        // 'conformity_id'
    ];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function project()
    {
        return $this->hasOne('App\Models\Project', 'id', 'project_id');
    }

    // public function conformity()
    // {
    //     return $this->hasOne('App\Models\Conformity', 'id', 'conformity_id');
    // }
    
    public function currency()
    {
        return $this->hasOne('App\Models\Currency', 'id', 'currency_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function deposits()
    {
        return $this->hasMany('App\Models\Deposit', 'invoice_id', 'id');
    }
    

}
