<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class TrainingProgram extends Model
{
    use HasFactory;

    // Sectors from the TESDA flyer
    public const SECTORS = [
        'Tourism (Hotel & Restaurant)',
        'Social, Community Development and Other Service',
        'Electrical and Electronics',
        'Information and Communication Technology',
        'TVET',
        'Construction',
    ];

    protected $fillable = [
        'created_by',
        'name',
        'sector',
        'description',
        'requirements',
        'schedule',
        'schedule_days',
        'schedule_start',
        'schedule_end',
        'break_start',
        'break_end',
        'duration_days',
        'duration_hours',
        'ctpr_number',
        'date_issued',
        'valid_until',
        'slots',
        'image_path',
        'tesda_accredited',
        'status',
    ];

    protected $casts = [
        'tesda_accredited' => 'boolean',
        'slots' => 'integer',
        'duration_days' => 'integer',
        'duration_hours' => 'integer',
        'date_issued' => 'date:Y-m-d',
        'valid_until' => 'date:Y-m-d',
        'schedule_days' => 'array',
    ];

    protected $appends = ['image_url', 'enrolled_count', 'slots_left', 'validity_status'];

    // Referral statuses that hold a seat in the program
    public const SLOT_STATUSES = ['Accepted by Maxima', 'Training Started'];

    public function getEnrolledCountAttribute(): int
    {
        return $this->referrals()->whereIn('status', self::SLOT_STATUSES)->count();
    }

    // null means the program has no slot limit (slots = 0)
    public function getSlotsLeftAttribute(): int
    {
        return max(0, $this->slots - $this->enrolled_count);
    }

    // valid, expiring (within 6 months), expired, or null without a date
    public function getValidityStatusAttribute(): ?string
    {
        if (!$this->valid_until) {
            return null;
        }

        $today = now()->startOfDay();

        if ($this->valid_until->lt($today)) {
            return 'expired';
        }

        $limit = now()->startOfDay()->addMonths(6);

        return $this->valid_until->lt($limit) ? 'expiring' : 'valid';
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class);
    }

    public function extraRequirementNames(): array
    {
        $defaults = DefaultRequirement::pluck('name')
            ->map(fn ($name) => mb_strtolower($name))
            ->all();

        return collect(preg_split('/[\r\n,]+/', (string) $this->requirements))
            ->map(fn ($item) => mb_substr(trim($item), 0, 100))
            ->filter()
            ->reject(fn ($item) => in_array(mb_strtolower($item), $defaults, true))
            ->unique(fn ($item) => mb_strtolower($item))
            ->values()
            ->all();
    }

    public function requirementNames(): array
    {
        return array_merge(
            DefaultRequirement::orderBy('id')->pluck('name')->all(),
            $this->extraRequirementNames()
        );
    }
}