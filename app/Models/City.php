<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

// Laravel 13!!!!!!
#[Fillable(['name'])]
class City extends Model
{
}
