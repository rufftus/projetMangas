@extends('layouts.master')
@section('content')

    <form method="POST" action="{{route('validManga') }}" enctype="multipart/form-data">

        @csrf
        <input type="hidden" name="id" value="{{$manga->id_manga}}">


        <h1>Filtrer les mangas par genre</h1>
        <label class="col-md-3">Genre:</label>
        <select class="form-select @error('genre') border-danger @enderror" name="genre">
            <option value="" disabled selected>
                Selectionnez un genre
            </option>
            @foreach($genres as $genre)
                <option value="{{$genre->id_genre}}" @if ($manga->id_genre==$genre->id_genre) selected @endif>>
                    {{$genre->lib_genre}}

                </option>


            @endforeach
        </select><br>



        <div class="form-group">
            <div class="col-md-12 col-md-offset-3">
                <button type="submit" class="btn btn-primary">
                    Valider
                </button>
                <button type="button" class="btn btn-secondary"
                        onclick="if (confirm('Annuler la saisie ?')) window.location='{{ url('/') }}'">
                    Annuler
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
    @endif



@endsection
