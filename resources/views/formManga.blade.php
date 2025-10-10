@extends('layouts.master')
@section('content')
    <div class="form-group">
        <label class="col-md-3">Titre:</label>
        <div class="col-md-6">
            <input type="text" name="titre" value="{{$manga->titre}}" class="form-control" required>
        </div>
    </div>

    <select class="form-select" name="genre">
        <option value="" disabled selected>
            Selectionnez un genre
        </option>
        @foreach($genres as $genre)
            <option value="{{$genre->id_genre}}">
                {{$genre->lib_genre}}
            </option>
        @endforeach
    </select>

    <select class="form-select" name="dessinateur">
        <option value="" disabled selected>
            Selectionnez un dessinateur
        </option>
        @foreach($dessinateurs as $dessinateur)
            <option value="{{$dessinateur->id_dessinateur}}">
                {{$dessinateur->lib_dessinateur}}
            </option>
        @endforeach
    </select>



@endsection
