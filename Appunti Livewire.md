# LIVEWIRE

- Documentazione  
> versione 3.x https://livewire.laravel.com/docs/3.x/quickstart  
> versione 4.x https://livewire.laravel.com/docs/4.x/quickstart


- E' un framework per creare delle UI (User Interface) reattive rimanendo in linguaggio PHP

- **CONVERTE LE RICHIESTE FATTE DAL BACK-END PHP IN CODICE FRONT-END JAVASCRIPT**


### Installazione  
- Command line: `composer require livewire/livewire`
    
    Con questo comando adesso è possibile trovare tra i comandi di laravel  
    `php artisan make:livewire`  
    che serve per creare **componenti livewire**  

### Creare un componente

[!IMPORTANT]  
Documentazione: 
> versione 3.x: https://livewire.laravel.com/docs/3.x/components  
> versione 4.x: https://livewire.laravel.com/docs/4.x/components 


`php artisan make:livewire counter`

- (v.3) Questo comando genera 2 file _counter.php_ sotto app/Livewie e _counter.blade.php_ sotto resources/views/limevire  
- (v.4) Si ha la possibilità di scelta fra 3 possibili modelli di creazione dei componenti

1. **Single-file components (SFC)**  
    
    `php artisan make:livewire counter`  
    [!NOTE] Se di default è impostato qualcosa di diverso da SFC, per utilizzare questa creazione è necessario usare **--sfc**
    
    Questo comando genera un unico file **⚡ counter.blade.php** contenente linguaggio php iniziale e linguaggio blade a seguire

    Caratteristiche di utilizzo :
    * Ideali per la maggior parte dei componenti  
    * Mantengono il codice correlato unito  
    * Facili da comprendere a colpo d'occhio  
    * Perfetti per componenti di piccole e medie dimensioni

2. **Multi-file components (MFC)**   
    
    `php artisan make:livewire counter --mfc`   
    
    Questo comando genera 2 file _counter.php_ e _counter.blade.php_ nella cartella _resources/views/components/counter/_  
    Opzionalmente possono essere creati contestualmente altri file 

    resources/views/components/counter/  
    ├── counter.php          # PHP class  
    ├── counter.blade.php    # Blade template  
    ├── counter.js           # JavaScript (optional) (--js)  
    ├── counter.css          # Scoped styles (optional) (--css)  
    ├── counter.global.css   # Global styles (optional) () _non considerare_  
    └── counter.test.php     # Pest test (optional, with --test flag) _non considerare_

    Caratteristiche di utilizzo :
    * Migliori per componenti ampi e complessi  
    * Supporto IDE e navigazione migliorati  
    * Separazione più netta quando i componenti contengono una quantità significativa di JavaScript

3. **Class-based components**

    `php artisan make:livewire counter --class`   

    Questo comando crea 2 file in 2 cartelle distinte

    _counter.blade.php_  
    resources/views/components/counter/  
    └── counter.blade.php    # Blade template
    
    _counter.php_  
    app/Liwewire/  
    └── counter.php    # Blade template

    Caratteristiche di utilizzo:
    * Familiari per gli sviluppatori che provengono da Livewire v2/v3
    * Tradizionale separazione delle responsabilità (separation of concerns) di Laravel 
    * Migliori per team con convenzioni già consolidate

[!NOTE]  
Per le lezioni sono utilizzati componenti class-based

## Componenti Livewire 

I componenti Limewire hanno la caratteristica che classi e componenti sono collegati.  
_ad esempio_: gli attributi definiti nella classe sono disponibili alla vista

---

<ins>Richiamare un componente livewire</ins>  

`livewire:nome-componente`  
nel caso di nomi multiparola, utilizzare la kebab-tag

---

<ins>Struttura</ins>

- Obbligatorietà di un unico html tag di origine

Ossia, questo è permesso
```
<div class="text-light">
    <h2>Titolo 1</h2>
</div> 
```

Ossia, questo NON è permesso
```
<div class="text-light">
    <h2>Titolo 1</h2>
</div>
<div>
    <h2>Titolo 2</h2>
</div> 
```

---

<ins>Actions</ins>


La classe legata al componente ha una funzione _render()_ che richiama la vista del componente. All'interno della classe possono essere definiti attributi pubblici.  
 - Quando un metodo dentro la classe modifica un attributo pubblico, viene richiamata la funzione render
    - Con questa struttura sono definite le chiamate asincrone

[!WARNING]  
Le richieste passano sempre da chiamate GET, POST, PUT, DELETE che sono a carico quindi del server. Per una reattività maggiore è necessario farle in JAVASCRIPT

- Ogni componente livewire:component avrà uno specifico ID, chiamato **wire:id**,  e ogni aggiornamento avviene in modo specifico su quel componente anche se si richiama lo stesso componenente n-volte sulla pagina. (_Vedi ispeziona elemento del browser_)

<ins>Actions Parametriche</ins>

Possiamo passare dei parametri alle action come nel caso di incrementByNum($num) 
E' possibile passare anche dei parametri nel codice html del componente 
`<button wire:click="incrementByNum({{$myNum}})" class="btn btn-info">+{{$myNum}}</button>`

### wire:click
con questo hook si associa un click di un bottone ad un metodo della classe legata al componente livewire

    ad esempio
    nel componente "counter"
    <button wire:click="increment()" class="btn btn-info">+</button>

associa il click sul bottone "+" al metodo "increment()"

- documentazione: https://livewire.laravel.com/docs/3.x/wire-click

### wire:model
con questo hook si associa un attributo della classe legata al componente livewire

    ad esempio
    nel componenente "create-article"
    <input wire:model="title" type="text" class="form-control" id="title">

associa l'input "title" all'attributo "$title"

### wire:submit
con questo hook si associa la submission di un form ad un metodo della classe legata al componente livewire

    ad esempio
    nel componenente "create-article"
    <form wire:submit="store" class="m-3 p-5 bg-secondary shadow rounded-3">

associa il click sul bottone "submit" al metodo "store()"

- Documentazione: https://livewire.laravel.com/docs/3.x/wire-model

---

## Validazione dati

Nella classe php si utilizza 

    #[Validate('required|min:3')]

prima di ogni attributo da validare 

Per modificare il messaggio di errore si utilizza il seguente formato

    #[Validate('required', message: 'Please provide a post title')]
    #[Validate('min:3', message: 'This title is too short')]

Nella funzione va utilizzato il metodo

    $this->validate();

Nel componente si utilizza

    @error('email') <span>{{ $message }}</span> @enderror

dopo ogni campo da validare

- Documentazione: https://livewire.laravel.com/docs/4.x/attribute-validate


### Validazioni in tempo reale

si utilizza l'invio dei dati in modi diversi

    wire:model.live
ogni lettera che scrivo viene inviata al server, aggiornata e mostrata in tempo reale
[!WARINING] Molto Costosa

    wire:model.live.debounce.1000ms
invia al server dopo un tot di ms (in questo caso 1000ms) che ho inserito l'ultima lettera

    wire:model.blur.live
aggiorna quando cambio il focus


## Chiamate DB

Il passaggio di dati come per il caso del index article viene spostato nella classe del componenente.

- Esempio #1
la logica è spostata da ArticleController al php del componente table-article TableArticle

        class TableArticle extends Component
        {
            public function render()
            {
                $articles = Article::all();
                return view('livewire.table-article', compact('articles'));
            }
        }

- Esempio #2
la logica è spostata da ArticleController al php del componente card-article CardArticle

        class CardArticle extends Component
        {
            public Article $article;

            public function render()
            {
                return view('livewire.card-article');
            }
        }

e l'oggetto $article è passato al componente dalla pagina index come un parametro (allo stesso modo in cui si passano i parametri nei componenti blade)

    <a class="btn btn-info" href="{{route('articles.show', compact('article'))}}">Mostra</a>

### UPDATE
L'aggiornamento si comporta in modo analogo alla funzione Store.
Unica attenzione al metodo **mount()** che è necessario per renderizzare il componente con i valori attuali nel DB.

    public function mount()
        {
            $this->title = $this->article->title;
            $this->subtitle = $this->article->subtitle;
            $this->body = $this->article->body;
        }

La funzione update() non può essere utilizzata al posto di store, dato che deve essere utilizzato il metodo update() dei modelli:
=> è necessario chiamarla con un altro nome (esempio updateArticle)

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

### DELETE
L'eliminazione di un oggetto si implementa con una metodo sul componente che contiene l'oggetto.

    <button wire:click="destroy({{$article}})" class="btn btn-danger">Elimina</button>

    public function destroy(Article $article){

        $article->delete();
    }
