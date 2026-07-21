<?php

namespace App\Models;

use App\Enums\BudgetRange;
use App\Enums\ContactPreference;
use App\Enums\InquiryStatus;
use App\Enums\ProjectTimeline;
use App\Enums\ProjectType;
use Database\Factories\ProjectInquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Cast;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'email',
    'company',
    'phone',
    'project_type',
    'budget_range',
    'timeline',
    'preferred_contact',
    'status',
    'source',
    'reference_url',
    'message',
    'assigned_to',
])]
#[Cast('project_type', ProjectType::class)]
#[Cast('budget_range', BudgetRange::class)]
#[Cast('timeline', ProjectTimeline::class)]
#[Cast('preferred_contact', ContactPreference::class)]
#[Cast('status', InquiryStatus::class)]
class ProjectInquiry extends Model
{
    /** @use HasFactory<ProjectInquiryFactory> */
    use HasFactory;
    use SoftDeletes;

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
