<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Transaction extends Model { protected $fillable = ['user_id', 'type', 'category', 'description', 'amount', 'occurred_at', 'source']; protected function casts(): array { return ['amount' => 'decimal:2', 'occurred_at' => 'date']; } public function user() { return $this->belongsTo(User::class); } }
