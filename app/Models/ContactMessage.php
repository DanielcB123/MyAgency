<?php

namespace App\Models;

use App\Enums\ContactPreference;
use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Cast;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'email',
    'subject',
    'preferred_contact',
    'message',
    'is_read',
])]
#[Cast('preferred_contact', ContactPreference::class)]
#[Cast('is_read', 'boolean')]
class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;
    use SoftDeletes;
}
