<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Project
 *
 * @property $id
 * @property $service_id
 * @property $code
 * @property $name
 * @property $warranty
 * @property $sector
 * @property $product
 * @property $project_type
 * @property $created_at
 * @property $updated_at
 *
 * @property Deliverable[] $deliverables
 * @property Order[] $orders
 * @property Service $service
 * @property ProjectType $project_type
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Project extends Model
{
    use HasFactory;
    
    static $rules = [
		'service_id' => 'required',
		'code' => 'required',
		'sector' => 'required',
		'product' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['service_id','code','name','warranty','sector','product','order'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function deliverables()
    {
        return $this->hasMany('App\Models\Deliverable', 'project_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orders()
    {
        return $this->hasMany('App\Models\Order', 'project_id', 'id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function service()
    {
        return $this->hasOne('App\Models\Service', 'id', 'service_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function project_type()
    {
        return $this->hasOne('App\Models\ProjectType', 'id', 'project_type_id');
    }

}
