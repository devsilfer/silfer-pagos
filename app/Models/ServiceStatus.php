<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ServiceStatus
 *
 * @property $id
 * @property $name
 * @property $color
 * @property $created_at
 * @property $updated_at
 *
 * @property Service $service
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ServiceStatus extends Model
{
    use HasFactory;

    static $rules = [
		'name' => 'required',
		'color' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['name','color'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function services()
    {
        return $this->hasMany('App\Models\Service', 'service_status_id', 'id');
    }
    

}
