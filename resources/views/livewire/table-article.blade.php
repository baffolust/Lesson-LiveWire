<div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 mt-3 bg-dark">

                <table class="table table-dark">
                    <thead>
                        <tr class="table-dark">
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">SubTitle</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($articles as $article)
                            
                        <tr>
                            <th scope="row">{{$article->id}}</th>
                            <td>{{$article->title}}</td>
                            <td>{{$article->subtitle}}</td>
                            <td>
                                <a class="btn btn-info" href="{{route('articles.show', compact('article'))}}">Mostra</a>
                                <a class="btn btn-warning" href="{{route('articles.edit', compact('article'))}}">Modifica</a>
                                <button wire:click="destroy({{$article}})" class="btn btn-danger">Elimina</button>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>



            </div>
        </div>
    </div>
</div>
