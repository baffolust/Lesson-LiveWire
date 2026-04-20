<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Attributes\Validate;
use Livewire\Component;

class EditArticle extends Component
{

    #[Validate('min:3', message: 'Il titolo deve essere lungo almeno 3 caratteri')]
    #[Validate('required', message: 'Il titolo è obbligatorio')]
    public $title;

    #[Validate('required|min:3')]
    public $subtitle;

    #[Validate('required|min:3')]
    public $body;

    public Article $article;

    // mount funziona come un costruttore. Serve quando devo renderizzare (mostrare a video un componenente con i suoi valori attuali)
    public function mount()
    {
        $this->title = $this->article->title;
        $this->subtitle = $this->article->subtitle;
        $this->body = $this->article->body;
    }

    // metodo che aggiorna l'articolo
    public function updateArticle()
    {

        $this->validate();

        $this->article->update([
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'body' => $this->body

        ]);

        /* $this->clearForm(); */
        $this->reset();

        session()->flash('message', 'Articolo aggiornato correttamente');
    }

    public function render()
    {
        return view('livewire.edit-article');
    }
}
