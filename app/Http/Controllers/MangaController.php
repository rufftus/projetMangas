<?php

namespace App\Http\Controllers;


use App\Services\MangaService;
use App\Services\GenreService;
use App\Models\Manga;
use Illuminate\Http\Request;

class MangaController extends Controller
{
    public function listMangas()
    {
        try{
            $service=new MangaService();
            $mangas=$service->getListMangas();
            foreach($mangas as $manga){
                if (!file_exists('assets\\images\\' . $manga->couverture)){
                    $manga->couverture="erreur.png";
                }
            }
            return view('listMangas', compact('mangas'));
        }

        catch(\Exception $exception){
            return view('error', compact('exception'));
        }
    }

    public function addManga()
    {
        try
        {
            $service=new GenreService();
            $genres=$service->getListGenres();
            $manga=new Manga();
            return view('formManga.blade.php',compact('genres','manga'));

        }
        catch(\Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

}
