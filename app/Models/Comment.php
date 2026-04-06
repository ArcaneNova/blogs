<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Comment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'post_id',
        'user_id',
        'parent_id',
        'name',
        'email',
        'website',
        'content',
        'status',
        'ip_address',
        'user_agent',
        'spam_score',
        'approved_at'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'spam_score' => 'decimal:2'
    ];

    // Relationships
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')->approved()->with('replies');
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSpam($query)
    {
        return $query->where('status', 'spam');
    }

    public function scopeParentComments($query)
    {
        return $query->whereNull('parent_id');
    }

    // Methods
    public function approve()
    {
        $this->update([
            'status' => 'approved',
            'approved_at' => now()
        ]);
    }

    public function markAsSpam()
    {
        $this->update(['status' => 'spam']);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isSpam()
    {
        return $this->status === 'spam';
    }

    public function getAvatarAttribute()
    {
        if ($this->user && $this->user->avatar) {
            return asset('storage/' . $this->user->avatar);
        }
        
        // Generate Gravatar
        $hash = md5(strtolower(trim($this->email)));
        return "https://www.gravatar.com/avatar/{$hash}?s=50&d=mp&r=g";
    }

    // Anti-spam methods
    public static function calculateSpamScore($data)
    {
        $score = 0;
        
        // Check for suspicious patterns
        if (self::hasSpamKeywords($data['content'])) {
            $score += 30;
        }
        
        if (self::hasExcessiveLinks($data['content'])) {
            $score += 25;
        }
        
        if (self::hasInvalidEmail($data['email'])) {
            $score += 20;
        }
        
        if (self::isRepeatedContent($data['content'])) {
            $score += 15;
        }
        
        if (self::hasCapitalizedWords($data['content'])) {
            $score += 10;
        }
        
        return min($score, 100);
    }

    private static function hasSpamKeywords($content)
    {
        $spamKeywords = [
            'buy now', 'click here', 'free money', 'make money fast',
            'viagra', 'cialis', 'casino', 'lottery', 'winner',
            'congratulations', 'limited time', 'act now', 'urgent',
            'guaranteed', 'risk free', 'no obligation'
        ];
        
        $content = strtolower($content);
        foreach ($spamKeywords as $keyword) {
            if (strpos($content, $keyword) !== false) {
                return true;
            }
        }
        
        return false;
    }

    private static function hasExcessiveLinks($content)
    {
        $linkCount = preg_match_all('/(https?:\/\/[^\s]+)/', $content, $matches);
        return $linkCount > 2;
    }

    private static function hasInvalidEmail($email)
    {
        return !filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    private static function isRepeatedContent($content)
    {
        // Check if this content was posted recently
        $recentDuplicate = self::where('content', $content)
            ->where('created_at', '>', Carbon::now()->subHours(24))
            ->exists();
            
        return $recentDuplicate;
    }

    private static function hasCapitalizedWords($content)
    {
        $words = explode(' ', $content);
        $capitalizedCount = 0;
        
        foreach ($words as $word) {
            if (strlen($word) > 2 && $word === strtoupper($word)) {
                $capitalizedCount++;
            }
        }
        
        return ($capitalizedCount / count($words)) > 0.3; // More than 30% capitalized
    }

}