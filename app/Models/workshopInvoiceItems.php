<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class workshopInvoiceItems extends Model
{
    use HasFactory;
    protected $table = 'workshop_invoice_items';
    public $timestamps = false;
}
