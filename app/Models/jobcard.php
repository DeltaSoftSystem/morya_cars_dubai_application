<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class jobcard extends Model
{
    use HasFactory;
    protected $table = 'jobcards';
    public $timestamps = false;
}
