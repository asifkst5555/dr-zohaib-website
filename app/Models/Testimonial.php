<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    protected $fillable = [
        'procedure_id', 'patient_name', 'location', 'treatment_label', 'before_text', 'quote', 'after_text',
        'video_url', 'consent_confirmed', 'is_approved', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['consent_confirmed' => 'boolean', 'is_approved' => 'boolean'];
    }

    public function procedure(): BelongsTo
    {
        return $this->belongsTo(Procedure::class);
    }

    /** Only shown publicly when approved AND the patient's consent is recorded. */
    public function scopeApproved(Builder $q): Builder
    {
        return $q->where('is_approved', true)->where('consent_confirmed', true)->orderBy('sort_order');
    }
}
