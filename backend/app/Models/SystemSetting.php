<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_key',
        'setting_value',
        'setting_type',
        'description',
        'is_encrypted',
        'updated_by',
    ];

    protected $casts = [
        'is_encrypted' => 'boolean',
    ];

    // Relationships
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Accessor for setting value based on type
    public function getSettingValueAttribute($value)
    {
        switch ($this->setting_type) {
            case 'boolean':
                return (bool) $value;
            case 'number':
                return (float) $value;
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }

    // Mutator for setting value
    public function setSettingValueAttribute($value)
    {
        switch ($this->setting_type) {
            case 'boolean':
                $this->attributes['setting_value'] = $value ? '1' : '0';
                break;
            case 'json':
                $this->attributes['setting_value'] = json_encode($value);
                break;
            default:
                $this->attributes['setting_value'] = (string) $value;
                break;
        }
    }

    // Scope for searching by key
    public function scopeByKey($query, $key)
    {
        return $query->where('setting_key', $key);
    }
}