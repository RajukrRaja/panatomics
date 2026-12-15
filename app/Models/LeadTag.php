<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LeadTag extends Model
{
    protected $table = 'lead_tags';

    protected $fillable = [
        'name',
        'slug',
        'color',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function leads(): BelongsToMany
    {
        return $this->belongsToMany(
            Lead::class,
            'lead_lead_tag',
            'lead_tag_id',
            'lead_id'
        )->withPivot('added_by')->withTimestamps();
    }
}
