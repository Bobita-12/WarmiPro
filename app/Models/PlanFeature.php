<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanFeature extends Model
{
    protected $table = 'plan_features';
    protected $primaryKey = 'id_feature';

    protected $fillable = [
        'id_plan',
        'nombre',
        'orden'
    ];

    /**
     * Relación: Una feature pertenece a un plan
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'id_plan', 'id_plan');
    }
}
