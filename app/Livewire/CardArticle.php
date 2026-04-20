<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;

class CardArticle extends Component
{

    public Article $article;

    public function render()
    {
        return view('livewire.card-article');
    }
}
