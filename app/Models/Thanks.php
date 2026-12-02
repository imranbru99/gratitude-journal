<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Thanks extends Model
{
    protected $table = 'thanks_lines';

    protected $fillable = ['for_date', 'one', 'two', 'three'];

    protected $casts = ['for_date' => 'date'];
}
