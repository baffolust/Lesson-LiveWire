<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreateArticle extends Component
{
    #[Validate('min:3', message: 'Il titolo deve essere lungo almeno 3 caratteri')]
    #[Validate('required', message: 'Il titolo è obbligatorio')]
    public $title;

    #[Validate('required|min:3')]
    public $subtitle;

    #[Validate('required|min:3')]
    public $body;

    public function store()
    {

        $this->validate();

        Article::create([
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'body' => $this->body

        ]);

        /* $this->clearForm(); */
        $this->reset();

        session()->flash('message', 'Articolo inserito correttamente');
    }

    /* Metodo per pulire il form SOC */
    protected function clearForm()
    {
        $this->title = "";
        $this->subtitle = "";
        $this->body = "";
    }


    public function render()
    {
        return view('livewire.create-article');
    }
}
