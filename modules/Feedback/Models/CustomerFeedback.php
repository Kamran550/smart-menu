
<?php

namespace Modules\Feedback\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerFeedback extends Model
{
    protected $fillable = ['restaurant_id', 'rating', 'comment'];
}
