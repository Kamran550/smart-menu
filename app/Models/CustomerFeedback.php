<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerFeedback extends Model
{
    use HasFactory;

    // Tablo adını açıkça belirtin
    protected $table = 'customer_feedbacks';

    protected $fillable = ['restaurant_id', 'rating', 'comment'];

    // Restoran ilişkisi
    public function restaurant()
    {
        return $this->belongsTo(Company::class, 'restaurant_id');
    }
}
