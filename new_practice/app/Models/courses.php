<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\course_categories;

class courses extends Model
{
    protected $fillable = [
        'name',
        'user_id',
        'description',
        'duration',
        'category_id',
    ];

    public function category(){
        return $this->belongsTo(course_categories::class)->first();
    }

    public function teacher(){
        return $this->belongsTo(User::class, 'user_id')->first();
    }
}
