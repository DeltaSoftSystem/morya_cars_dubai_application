<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class jobImage extends Model
{
    use HasFactory;
    protected $table = 'job_images';
    public $timestamps = false;
}
