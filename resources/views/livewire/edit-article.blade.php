<div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <x-message />
                <form wire:submit="updateArticle" class="m-3 p-5 bg-secondary shadow rounded-3">
                    <div class="mb-3">
                        {{ $title }}
                        <label for="title" class="form-label">Titolo Articolo</label>
                        <input wire:model.blur.live="title" type="text" class="form-control" id="title">
                        @error('title')
                            <span class="bg-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Sottotitolo Articolo</label>
                        <input wire:model="subtitle" type="text" class="form-control" id="subtitle">
                        @error('subtitle')
                            <span class="bg-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Testo Articolo</label>
                        <textarea wire:model="body" name="" id="body" class="form-control" rows="6"></textarea>
                        @error('body')
                            <span class="bg-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>

</div>
