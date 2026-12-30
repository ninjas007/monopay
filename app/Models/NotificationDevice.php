<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NotificationDevice extends Model
{
    protected $fillable = ['user_id', 'name', 'token_hash', 'enabled_sources', 'last_seen_at'];
    protected function casts(): array { return ['enabled_sources' => 'array', 'last_seen_at' => 'datetime']; }
    public function user() { return $this->belongsTo(User::class); }
}
