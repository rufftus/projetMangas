@extends('layouts.master')

@section('content')
<table class="table table-bordered table-striped">
    <thead>

    <tr>
        <td>Couverture</td>

        <td>
            Titre
        </td>

        <td>
            Genre
        </td>

        <td>
            Dessinateur
        </td>

        <td>
            Scenariste
        </td>

        <td>
            Prix
        </td>

        <td>
            🖊
        </td>

        <td>
            🗑
        </td>
    </tr>
    </thead>
    @foreach($mangas as $manga)
        <tr>
            <td><img class="img-thumbnail" src="{{ url('/assets/images/'.$manga->couverture) }}"></td>
            <td>{{$manga->titre}}</td>
            <td>{{$manga->lib_genre}}</td>
            <td>{{$manga->nom_dessinateur}}</td>
            <td>{{$manga->nom_scenariste}}</td>
            <td>{{$manga->prix}}</td>
            <td><a href="{{route('editManga',$manga->id_manga)}}"><i class="bi"></i>🖊</a></td>
            <td><a onclick="return confirm('Supprimer ce manga ?')"
                   href="{{route('removeManga',$manga->id_manga)}}"><i class="bi">🗑️</i></a></td>
        </tr>

    @endforeach

</table>

@endsection
