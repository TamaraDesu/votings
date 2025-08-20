<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
     protected $guarded = ["id"];
    /** @use HasFactory<\Database\Factories\CandidateFactory> */
    use HasFactory;
}
