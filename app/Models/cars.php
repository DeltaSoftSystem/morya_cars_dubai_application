<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\car_image;

class cars extends Model
{
    use HasFactory;
    protected $fillable = [
        
        'brand', 'model', 'variant', 'regional_speck', 'mfgDate', 'color', 'fuelType', 'usedKm', 'vinNo', 'engineNo', 'noOfOwner', 'hayaza', 'mulkiya', 'vcc', 'semistry', 'secondKey', 'agentId', 'sellerId', 'branchId', 'locationId', 'remark', 'docket_no'
    ];
    // protected $appends = ['car_id'];
    public $timestamps = false;

    public function carsImages(){
        return $this->hasMany(car_image::class, 'carId', 'id');
    }

   
    
}
