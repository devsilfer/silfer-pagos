<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PaymentTag
 *
 * @property $id
 * @property $name
 * @property $created_at
 * @property $updated_at
 *
 * @property PaymentType[] $paymentTypes
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PaymentTag extends Model
{
    use HasFactory;

    static $rules = [
		'name' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function paymentTypes()
    {
        return $this->hasMany('App\Models\PaymentType', 'payment_tag_id', 'id');
    }
    
}
