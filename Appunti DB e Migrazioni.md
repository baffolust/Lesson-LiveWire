# DB e MIGRAZIONI
Per creare un modello e la relativa migrazione

    php artisan make:model NomeModello -m

dove
- _NomeModello_ è il nome del modello, da indicare con la prima lettare maiuscola
- _-m_ serve per creare la migrazione

<ins> MIGRAZIONE </ins>

    $table->id();
ID della tabella, creato di default

    $table->string('name');
Colonna di tipo stringa (max 255 caratteri)

    $table->text('description'); 
Colonna di tipo testo, una stringa con 10k caratteri

    $table->float('price'); 
Colonna di tipo numero con decimali

    $table->timestamps();
Colonna con timestamp, creato di default

<ins> MODELLO </ins>

Laravel definisce una proprietà 

protected $fillable 

per garantire una maggiore sicurezza dei modelli.

**$fillable** è un array nel quale si definiscono i nomi dei campi del modello

    protected $fillable = [
        'name',
        'description',
        'price'
    ];

**Lanciare la migrazione**
    
    php artisan migrate

per tornare indietro

    php artisan migrate:rollback

