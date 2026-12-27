<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
class Lead extends Model {
    public const STATUSES = ['new', 'contacted', 'qualified', 'won', 'lost'];
    public const SOURCES = ['website', 'referral', 'campaign'];
    protected $fillable = ['name', 'email', 'company', 'source', 'status', 'assigned_to'];
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function activities() { return $this->hasMany(LeadActivity::class); }
    public function scopeVisibleTo(Builder $query, User $user): Builder {
        return $user->isManager() ? $query : $query->where('assigned_to', $user->id);
    }
}
