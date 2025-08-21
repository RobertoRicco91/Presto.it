<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use App\Jobs\RemoveFaces;
use App\Jobs\ResizeImage;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use App\Jobs\GoogleVisionLabelImage;
use App\Jobs\GoogleVisionSafeSearch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class CreateArticleForm extends Component
{
    use WithFileUploads;
    #[Validate]
    public $title;
    #[Validate]
    public $body;
    #[Validate]
    public $prize;
    #[Validate]
    public $category;
    public $temporary_images;
    public $images = [];
    public $article;


    public function updatedTemporaryImages() {
        if ($this -> validate([
            'temporary_images.*' => 'image|mimes:jpg,jpeg,png|max:1024',
            'temporary_images' => 'max:6',
        ])) {

            foreach ($this->temporary_images as $image) {

                $this -> images[] = $image;
            }
        }
    }

    public function store(){

        $this->validate();

        $this->article= Article::create([

            'user_id'=> Auth::id(),
            'title' => $this->title,
            'body' => $this->body,
            'prize' => $this->prize,
            'category_id'=> $this->category
        ]);

            if (count($this->images) > 0) {
                foreach ($this->images as $image) {
                    $newFileName = "articles/{$this->article->id}";
                    $newImage = $this->article->images()->create(['path'=>$image->store($newFileName, 'public')]);
                    // dispatch(new ResizeImage($newImage->path, 500, 500));
                    // dispatch(new GoogleVisionSafeSearch($newImage->id));
                    // dispatch(new GoogleVisionLabelImage($newImage->id));
                    RemoveFaces::withChain([
                        new ResizeImage($newImage->path, 500, 500),
                        new GoogleVisionSafeSearch($newImage->id),
                        new GoogleVisionLabelImage($newImage->id)
                    ])->dispatch($newImage->id);
                }

                File::deleteDirectory(storage_path('/app/livewire-tmp'));
            }


            session()->flash('success' , 'Articolo creato con successo');
            $this->clearForm();


    }





    protected function clearForm(){

        $this->title = '';
        $this->body = '';
        $this->prize = '';
        $this->category = '';
        $this->images = [];

    }

    public function rules(){
        return [
            'title' => 'required|string|max:25|min:3',
            'body' => 'required|string|max:500|min:20',
            'prize' => 'required|string|min:1',
            'category' => 'required',
        ];
    }
    public function messages(){
        return [
            'title.required' => 'Il titolo è obbligatorio',
            'body.required' => 'La descrizione è obbligatorio',
            'prize.required' => 'Il prezzo è obbligatorio',
            'category.required' => 'La categoria è obbligatorio',
        ];
    }
    public function render()
    {
        return view('livewire.create-article-form');
    }







    public function removeImage($key) {
        if (in_array($key, array_keys($this->images))) {
           unset($this->images[$key]);
        }
    }
}
