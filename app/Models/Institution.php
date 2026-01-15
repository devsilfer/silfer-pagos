<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Institution
 *
 * @property $id
 * @property $name
 * @property $vat
 * @property $abbreviation
 * @property $department
 * @property $institution_type_id
 * @property $created_at
 * @property $updated_at
 *
 * @property InstitutionType $institutionType
 * @property Investigation[] $investigations
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Institution extends Model
{
    use HasFactory;
    
    static $rules = [
		'name' => 'required',
		'vat' => 'required',
		'institution_type_id' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['name','vat','abbreviation','department','institution_type_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function institutionType()
    {
        return $this->hasOne('App\Models\InstitutionType', 'id', 'institution_type_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function investigations()
    {
        return $this->hasMany('App\Models\Investigation', 'institution_id', 'id');
    }
    

}
