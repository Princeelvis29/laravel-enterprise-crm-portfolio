<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LeadActivity extends Model {
    protected $fillable = ['user_id', 'type', 'message'];
    public function author() { return $this->belongsTo(User::class, 'user_id'); }
}
