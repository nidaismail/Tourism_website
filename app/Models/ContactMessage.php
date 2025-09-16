<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Reservation;
class ContactMessage extends Model
{
    use HasFactory;

    // Define the table name if it differs from the plural form of the model name
    protected $table = 'contact_messages';

    // Define the fillable attributes
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
    ];
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
