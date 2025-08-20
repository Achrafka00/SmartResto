<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesPrediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'predicted_sales',
        'confidence_score',
        'prediction_date'
    ];

    protected $casts = [
        'prediction_date' => 'date',
        'predicted_sales' => 'float',
        'confidence_score' => 'float'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}