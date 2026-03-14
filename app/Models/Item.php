<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Item extends Model {
    protected $guarded = []; // Ini membuka semua pintu agar tidak error mass assignment
}