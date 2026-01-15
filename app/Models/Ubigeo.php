<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Ubigeo
 *
 * @property $id
 * @property $departamento
 * @property $provincia
 * @property $distrito
 * @property $created_at
 * @property $updated_at
 *
 * @property Contact[] $contacts
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Ubigeo extends Model
{
    use HasFactory;

    static $rules = [
		'departamento' => 'required',
		'provincia' => 'required',
		'distrito' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['departamento','provincia','distrito'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function contacts()
    {
        return $this->hasMany('App\Models\Contact', 'ubigeo_id', 'id');
    }
    

}
