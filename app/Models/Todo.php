<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Todo extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'completed',
        'user_id',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($todo) {
            $todo->user_id = $todo->user_id ?: Auth::id();
        });
    }

    /**
     * Get the user that owns the todo.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
