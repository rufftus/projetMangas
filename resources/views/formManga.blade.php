@extends('layouts.master')
@section('content')

    <form method="POST" action="{{route('validManga') }}" enctype="multipart/form-data">

        @csrf
        <input type="hidden" name="id" value="{{$manga->id_manga}}">

        <div class="form-group">
        <label class="col-md-3">Titre:</label>
        <div class="col-md-6">
            <input type="text" name="titre" value="{{$manga->titre}}" required  class="form-control" >
            @if ($manga->titre==$titre->titre) selected @endif>


        </div>
    </div><br>

        <label class="col-md-3">Genre:</label>
    <select class="form-select" name="genre">
        <option value="" disabled selected>
            Selectionnez un genre
        </option>
        @foreach($genres as $genre)
            <option value="{{$genre->id_genre}}">
                {{$genre->lib_genre}}
            </option>

            @if ($manga->id_genre==$genre->id_genre) selected @endif>

        @endforeach
    </select><br>

        <label class="col-md-3">Dessinateur:</label>
    <select class="form-select" name="dessinateur">
        <option value="" disabled selected>
            Selectionnez un dessinateur
        </option>
        @foreach($dessinateurs as $dessinateur)
            <option value="{{$dessinateur->id_dessinateur}}">
                {{"$dessinateur->nom_dessinateur $dessinateur->prenom_dessinateur"}}
            </option>

            @if ($manga->id_dessinateur==$dessinateurs->nom_dessinateur  ) selected @endif>

        @endforeach
    </select><br>

        <label class="col-md-3">Scenariste:</label>
        <select class="form-select" name="scenaristes">
            <option value="" disabled selected>
                Selectionnez un scenariste
            </option>
            @foreach($scenaristes as $scenariste)
                <option value="{{$scenariste->id_scenariste}}">
                    {{"$scenariste->nom_scenariste $scenariste->prenom_scenariste"}}
                </option>
            @endforeach
        </select><br>





    <div class="form-group">
        <label class="col-md-3">Prix:</label>
        <div class="col-md-6">
            <input type="number" name="prix" value="{{$manga->prix}}" class="form-control" required>
            @if ($manga->prix==$prix->prix) selected @endif>

        </div>
    </div>
        <br>

        <div class="form-group">
            <label class="col-md-3">Couverture</label>
            <div class="col-md-6">
                <input type="hidden" name="MAX_FILE_SIZE" value="504800">
                <input type="file" accept="image/*" name="couv" class="form-control">
            </div>
        </div>
<br>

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





@endsection
