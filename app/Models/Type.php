<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Type extends Model
{
    protected $table = 'types';

    protected $fillable = ['id', 'key', 'name', 'url'];

    public $timestamps = false;

    /**
     * @return HasMany<Link, $this>
     */
    public function links(int $userId): HasMany
    {
        return $this->hasMany(Link::class)->where('user_id', $userId);
    }
}
