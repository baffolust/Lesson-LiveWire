<div class="text-light">
    <h2>Componente livewire</h2>
    {{-- Simplicity is the consequence of refined emotions. - Jean D'Alembert --}}

    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3> {{ $count }}</h3> {{-- L'attributo pubblico è disponibile alla vista --}}
            </div>
            <div class="col-12 col-md-6">
                <button wire:click="increment" class="btn btn-danger">+</button> {{-- wire:click collega il click al metodo increment della classe counter.php--}}
                <button wire:click="decrement" class="btn btn-primary">-</button> {{-- wire:click collega il click al metodo decrement della classe counter.php--}}
                <button wire:click="incrementByNum({{$myNum}})" class="btn btn-info">+{{$myNum}}</button> {{-- wire:click collega il click al metodo incrementByNum()della classe counter.php passando il parametro "10"--}}
            </div>

        </div>
    </div>

</div>
