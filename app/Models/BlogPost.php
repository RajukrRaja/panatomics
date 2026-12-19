<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class BlogPost extends Model
{
    protected $fillable = ['slug','title','excerpt','content','category','category_slug','tags','featured_image','image_alt','meta_title','meta_description','focus_keyword','status','published_at','noindex','author_id'];
    protected function casts(): array { return ['tags'=>'array','published_at'=>'datetime','noindex'=>'boolean']; }
    public function scopePublished($query)
    {
        return $query->where('status','published')->whereNotNull('published_at')->where('published_at','<=',now());
    }
    public function getDisplayStatusAttribute(): string
    {
        return $this->status === 'published' && $this->published_at?->isFuture() ? 'scheduled' : $this->status;
    }
    public function renderedContent(): string
    {
        return Str::markdown($this->content, ['html_input'=>'strip','allow_unsafe_links'=>false,'max_nesting_level'=>20]);
    }
}
