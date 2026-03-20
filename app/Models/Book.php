<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $guarded = [];

    public function student(){
        return $this->belongsTo(Student::class);
    }

}
