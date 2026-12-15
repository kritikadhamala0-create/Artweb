<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['category_id','title','description','price','level','image'];
    public function category(){ return $this->belongsTo(Category::class); }
    public function schedules(){ return $this->hasMany(Schedule::class); }
    public function enrollments(){ return $this->hasMany(Enrollment::class); }
}
