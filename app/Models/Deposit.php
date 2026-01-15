<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Deposit
 *
 * @property $id
 * @property $invoice_id
 * @property $payment_id
 * @property $created_at
 * @property $updated_at
 *
 * @property Invoice $invoice
 * @property Payment $payment
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Deposit extends Model
{
    use HasFactory;
    
    static $rules = [
		'project_id' => 'required',
		'payment_id' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['project_id','payment_id','type','invoice_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function project()
    {
        return $this->hasOne('App\Models\Project', 'id', 'project_id');
    }

    public function invoice()
    {
        return $this->hasOne('App\Models\Invoice', 'id', 'invoice_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function payment()
    {
        return $this->hasOne('App\Models\Payment', 'id', 'payment_id');
    }
    

}
