<?php

namespace App\Services;


use App\Models\Manga;
use Illuminate\Database\QueryException;
use App\Exceptions\UserException;


class MangaService
{
    public function getListMangas()
    {
        try{
            $liste=Manga::query()
                ->select('manga.*','genre.lib_genre','dessinateur.nom_dessinateur','scenariste.nom_scenariste')
                ->join('genre','genre.id_genre','=','manga.id_genre')
                ->join('dessinateur','dessinateur.id_dessinateur','=','manga.id_dessinateur')
                ->join('scenariste','scenariste.id_scenariste','=','manga.id_scenariste')
                ->get();
            return $liste;
        }catch(QueryException $exception){
            $userMessage="Impossible dacceder a la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function saveManga(Manga $manga)
    {
        try
        {
            $manga->save();
        }
        catch (QueryException $exception)
        {
            if(!$manga->id_genre){
                $userMessage="Vous devevez selectionner une genre";
            }
            else if(!$manga->id_dessinateur)
            {
                $userMessage="Vous devez selectionner un dessinateur";
            }
            else if(!$manga->id_scenariste)
            {
                $userMessage="Vous devez selectionner un scenariste";
            }
            else if(!$manga->couverture)
            {
                $userMessage="Vous devez selectionner une image de couverture";
            }
            else
            {
                $userMessage="Impossible de mettre a jour la base de données";
            }
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getManga($id)
    {
        $manga=Manga::query()->find($id);
        return $manga;
    }

    public function deleteManga($id_manga)
    {
        $manga=Manga::query()->find($id_manga);
        $manga->delete();
    }

    public function getListMangasGenre($id_genre)
    {
        return Manga::where('id_genre', $id_genre)->get();
    }

}
