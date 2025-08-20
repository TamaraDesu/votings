<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public function candidates()
{
    return $this->hasMany(Candidate::class);
}
     protected $guarded = ["id"];
    /** @use HasFactory<\Database\Factories\EventsFactory> */
    use HasFactory;
}
