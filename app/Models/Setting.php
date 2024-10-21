<?php

namespace App\Models;

use App\Relationships\FileRelationship;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory, HasUuids, FileRelationship;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'url',
        'email',
        'default_country',
        'default_currency',
        'tax_rate',
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_email',
        'smtp_sender_name',
        'smtp_encryption',
        'status'
    ];

    public function favicon()
    {
        return $this->fileUrl('favicon');
    }

    public function logo()
    {
        return $this->fileUrl('logo');
    }
}
