<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class actor extends Model
{
    public $timestamps = false;
    protected $table = 'actor';
    protected $primaryKey = 'actor_id';
    protected $fillable = ['first_name', 'last_name'];
}
