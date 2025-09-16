<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Feedback;
use App\Models\ContactMessage;


class Reservation extends Model
{
    use HasFactory;
    protected $fillable = [
        'phone',
        'destination',
        'guest',
    ];
    public function notesFeedback()
    {
        return $this->hasMany(NotesFeedback::class);
    }
    
    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }
}
