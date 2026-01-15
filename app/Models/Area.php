<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    static $rules = [
		  'name' => 'required',
    ];

    protected $perPage = 20;
    protected $fillable = ['name'];

    public function expenses()
    {
        return $this->hasMany('App\Models\Expense', 'expense_id', 'id');
    }
    

}
