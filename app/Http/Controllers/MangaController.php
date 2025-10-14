<?php

namespace App\Http\Controllers;


use App\Models\Genre;
use App\Services\MangaService;
use App\Services\GenreService;
use App\Services\DessinateurService;
use App\Services\ScenaristeService;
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
            $serviced=new DessinateurService();
            $services=new ScenaristeService();
            $genres=$service->getListGenres();
            $dessinateurs=$serviced->getListDessinateur();
            $scenaristes=$services->getListScenariste();
            $manga=new Manga();
            return view('formManga',compact('genres','manga','dessinateurs','scenaristes'));

        }
        catch(\Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function validManga(Request $request)
    {
        try
        {
            $service=new MangaService();
            $manga=new Manga();

            $manga->titre=$request->input('titre');
            $manga->id_genre=$request->input('genre');
            $manga->id_dessinateur=$request->input('dess');
            $manga->id_scenariste=$request->input('scen');
            $manga->prix=$request->input('prix');

            $couv=$request->input('couv');
            if($couv)
            {
                $manga->couverture=$couv->getClientOriginalName();
                $couv->move(public_path() . 'assets\\images\\', $manga->couverture);
            }
            $service->saveManga($manga);
            return redirect()->route('listMangas');
        }
        catch (\Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

}
