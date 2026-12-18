<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    public const TYPES = [
        'consultation_call' => 'Consultation call',
        'symptom_callback' => 'Symptom callback',
        'contact' => 'Contact form',
    ];

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'booked' => 'Booked', 'closed' => 'Closed'];

    public const CONCERNS = [
        'Knee pain', 'Hip pain', 'Sports injury', 'Problem after a previous replacement', 'Other concern', 'Not sure yet',
    ];

    public const DAYS = ['Any day', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public const TIMES = ['Any time', 'Morning', 'Afternoon', 'Evening'];

    protected $fillable = [
        'type', 'name', 'phone', 'email', 'concern', 'patient_type', 'preferred_day', 'preferred_time',
        'city', 'country', 'message', 'source_page', 'status', 'admin_notes', 'contacted_at', 'ip_address', 'user_agent',
    ];

    protected function casts(): array
    {
        return ['contacted_at' => 'datetime'];
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
