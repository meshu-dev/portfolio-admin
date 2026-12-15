<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Link extends Model
{
    use HasUuids;

    protected $table = 'links';

    protected $fillable = ['user_id', 'name', 'url', 'icons'];

    public $timestamps = false;

    /**
     * @return BelongsToMany<File, $this>
     */
    public function files(): BelongsToMany
    {
        return $this->belongsToMany(File::class, 'link_files', 'link_id', 'file_id');
    }

    /**
     * @return BelongsToMany<Type, $this>
     */
    public function types(): BelongsToMany
    {
        return $this->belongsToMany(Type::class, 'type_links', 'link_id', 'type_id');
    }

    protected function casts(): array
    {
        return [
            'icons' => 'json',
        ];
    }
}
