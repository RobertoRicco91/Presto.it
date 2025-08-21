<?php

namespace App\Models;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Scout\Searchable;
use App\Models\Image;

class Article extends Model
{

    use Searchable;

    protected $fillable = ['title', 'body', 'prize', 'user_id', 'category_id'];

    public function category():BelongsTo{

        return $this->belongsTo(Category::class);
    }

    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function  toSearchableArray(){
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
            'category' => $this->category,
        ];
    }

    public function setAccepted($value){
        $this->is_accepted= $value;
        $this->save();
        return true;
    }

    public static function toBeRevisedCount(){
        return Article::where('is_accepted', null)->count();
    }


    public static function toBeRevisedCountTwo(){
        return Article::where('is_accepted', false)->count();
    }


    public function images():HasMany
    {
        return $this->hasMany(Image::class);
    }


}
