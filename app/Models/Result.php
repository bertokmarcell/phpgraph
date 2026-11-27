<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['point', 'competition_id','user_id'])]
class Result extends Model
{
    /** @use HasFactory<\Database\Factories\ResultFactory> */
    use HasFactory;
    public function competition()
    {
        return $this->hasmany(Competition::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
