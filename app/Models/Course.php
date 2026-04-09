<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Course extends Model {
protected $fillable=['name','credits','day','time'];

public function students(){
return $this->belongsToMany(Student::class,'enrollments');
}
}
