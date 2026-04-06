<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function items()
    {
        return $this->hasMany(MenuItem::class)->whereNull('parent_id')->orderBy('sort_order');
    }

    public function allItems()
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getItemsTreeAttribute()
    {
        return $this->buildTree($this->allItems);
    }

    private function buildTree($items, $parentId = null)
    {
        $tree = collect();
        
        foreach ($items as $item) {
            if ($item->parent_id == $parentId) {
                $item->children = $this->buildTree($items, $item->id);
                $tree->push($item);
            }
        }
        
        return $tree;
    }
}
