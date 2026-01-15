<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;
    
    static $rules = [
		'area_id' => 'required',
		'service_id' => 'required',
		'date' => 'required',
    ];
    
    protected $perPage = 20;
    protected $fillable = ['area_id', 'service_id', 'payment_type_id', 'expense_type_id', 'name', 'amount', 'code', 'payment_date', 'due_date', 'description', 'document', 'status'];
    
    public function areas()
    {
        return $this->hasOne('App\Models\Area', 'id', 'area_id');
    }

    public function services()
    {
        return $this->hasOne('App\Models\Service', 'id', 'service_id');
    }

    public function payment_tags()
    {
        return $this->hasOne('App\Models\PaymentType', 'id', 'payment_type_id');
    }

    public function expense_types()
    {
        return $this->hasOne('App\Models\ExpenseType', 'id', 'expense_type_id');
    }
}
