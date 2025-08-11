<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'parent_id', 'priority'];


    public function parent()
    {
        return $this->belongsTo(Language::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Language::class, 'parent_id')->with('children');
    }

    public function infos()
    {
        return $this->hasMany(Info::class);
    }
}
