<x-layout title="{{ $article->title }}">

    <div class="container">
        <div class="row justify-content-center my-4">
            <div class="col-12 col-md-6">

                <livewire:card-article :article="$article"/>

            </div>
        </div>
    </div>

</x-layout>
