<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadPipelineStage extends Model
{
    protected $table = 'lead_pipeline_stages';

    protected $fillable = [
        'pipeline_id',
        'name',
        'slug',
        'color',
        'sort_order',
        'probability',
        'is_won',
        'is_lost',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'probability' => 'decimal:2',
            'is_won' => 'boolean',
            'is_lost' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function pipeline(): BelongsTo
    {
        return $this->belongsTo(LeadPipeline::class, 'pipeline_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'pipeline_stage_id');
    }

    public function deals(): HasMany
    {
        return $this->hasMany(LeadDeal::class, 'stage_id');
    }
}
