<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesReport extends Model
{
    protected $table = 'sales_reports';

    protected $fillable = [
        'report_date', 'total_transactions', 'total_revenue', 'product_sales'
    ];

    protected $dates = ['report_date'];

    public $timestamps = true;
}
