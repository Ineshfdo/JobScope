<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    public function scopeFilter($query, array $filters) {
        
    if (!empty($filters['tag'])) {
        $query->where('tags', 'like', '%' . $filters['tag'] . '%');
    }

    if (!empty($filters['search'])) {
        $query->where('title', 'like', '%' . $filters['search'] . '%')
              ->orWhere('description', 'like', '%' . $filters['search'] . '%')
              ->orWhere('tags', 'like', '%' . $filters['search'] . '%');
    }

}
    //Relationship To User
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
