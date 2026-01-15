<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Degree
 *
 * @property $id
 * @property $name
 * @property $created_at
 * @property $updated_at
 *
 * @property Investigation[] $investigations
 * @property Investigation[] $investigations
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Degree extends Model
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
    public function investigations1()
    {
        return $this->hasMany('App\Models\Investigation', 'current_degree_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */

    public function investigations2()
    {
        return $this->hasMany('App\Models\Investigation', 'desired_degree_id', 'id');
    }
    

}
