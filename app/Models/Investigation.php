<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Investigation
 *
 * @property $id
 * @property $service_id
 * @property $investigation_type_id
 * @property $institution_id
 * @property $current_career_id
 * @property $desired_career_id
 * @property $current_degree_id
 * @property $desired_degree_id
 * @property $created_at
 * @property $updated_at
 *
 * @property Career $career
 * @property Degree $degree
 * @property Degree $degree
 * @property Institution $institution
 * @property InvestigationType $investigationType
 * @property Service $service
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Investigation extends Model
{
    use HasFactory;
    
    static $rules = [
		'service_id' => 'required',
		'investigation_type_id' => 'required',
		'institution_id' => 'required',
		'current_career_id' => 'required',
		'desired_career_id' => 'required',
		'current_degree_id' => 'required',
		'desired_degree_id' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['service_id','investigation_type_id','institution_id','current_career_id','desired_career_id','current_degree_id','desired_degree_id'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function current_areer()
    {
        return $this->hasOne('App\Models\Career', 'id', 'current_career_id');
    }

    public function desired_career()
    {
        return $this->hasOne('App\Models\Career', 'id', 'desired_career_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function current_degree()
    {
        return $this->hasOne('App\Models\Degree', 'id', 'current_degree_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function desired_degree()
    {
        return $this->hasOne('App\Models\Degree', 'id', 'desired_degree_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function institution()
    {
        return $this->hasOne('App\Models\Institution', 'id', 'institution_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function investigationType()
    {
        return $this->hasOne('App\Models\InvestigationType', 'id', 'investigation_type_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function service()
    {
        return $this->hasOne('App\Models\Service', 'id', 'service_id');
    }
    

}
