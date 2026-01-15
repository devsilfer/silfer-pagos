<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Contact
 *
 * @property $id
 * @property $email
 * @property $identification_type
 * @property $identificationtype_number
 * @property $firstname
 * @property $lastname
 * @property $phone1
 * @property $genre
 * @property $birthday
 * @property $address
 * @property $description
 * @property $is_company
 * @property $vat
 * @property $company_name
 * @property $company_abbreviation
 * @property $estado
 * @property $ubigeo_id
 * @property $created_at
 * @property $updated_at
 *
 * @property Customer[] $customers
 * @property Payout[] $payouts
 * @property Ubigeo $ubigeo
 * @property User[] $users
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Contact extends Model
{
    use HasFactory;

    static $rules = [
		'is_company' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = [
        'email','identification_type','identificationtype_number','firstname','lastname','phone1','genre','birthday','address','description','contact_mean_id','is_company','vat','company_name','company_abbreviation','estado','ubigeo_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function customers()
    {
        return $this->hasMany('App\Models\Customer', 'contact_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payouts()
    {
        return $this->hasMany('App\Models\Payout', 'contact_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function ubigeo()
    {
        return $this->hasOne('App\Models\Ubigeo', 'id', 'ubigeo_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function contact_mean()
    {
        return $this->hasOne('App\Models\ContactMean', 'id', 'contact_mean_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->hasMany('App\Models\User', 'contact_id', 'id');
    }


}
