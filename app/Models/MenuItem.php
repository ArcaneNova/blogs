<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'parent_id',
        'title',
        'url',
        'route_name',
        'route_params',
        'target',
        'icon',
        'css_class',
        'sort_order',
        'is_active',
        'type',
        'reference_id'
    ];

    protected $casts = [
        'route_params' => 'array',
        'is_active' => 'boolean'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort_order');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'reference_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'reference_id');
    }

    public function page()
    {
        return $this->belongsTo(Page::class, 'reference_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getUrlAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }

        switch ($this->type) {
            case 'route':
                return $this->route_name ? route($this->route_name, $this->route_params ?? []) : '#';
            
            case 'category':
                return $this->category ? route('category.show', $this->category->slug) : '#';
            
            case 'post':
                return $this->post ? route('post.show', $this->post->slug) : '#';
            
            case 'page':
                return $this->page ? route('page.show', $this->page->slug) : '#';
            
            default:
                return $value ?? '#';
        }
    }

    public function getFullUrlAttribute()
    {
        $url = $this->url;
        
        // If it's not a full URL and doesn't start with /, add the base URL
        if (!str_starts_with($url, 'http') && !str_starts_with($url, '/')) {
            return url($url);
        }
        
        return $url;
    }
}
