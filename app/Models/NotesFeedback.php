<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotesFeedback extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = ['note', 'feedback', 'reservation_id'];
    public function reservation()
{
    return $this->belongsTo(Reservation::class);
}
}