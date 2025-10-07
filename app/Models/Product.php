<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    // dieu chinh khoa chinh truy van
    protected $primaryKey = "MASP";
    protected $keyType = "string";
    public $incrementing = false;
}
