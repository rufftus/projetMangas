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
            $manga->id_dessinateur=$request->input('dessinateur');
            $manga->id_scenariste=$request->input('scenaristes');
            $manga->prix=$request->input('prix');

            $couv=$request->file('couv');
            if($couv)
            {
                $manga->couverture=$couv->getClientOriginalName();
                $couv->move(public_path() . '\assets\images', $manga->couverture);
            }
            $service->saveManga($manga);
            return redirect()->route('listMangas');
        }
        catch (\Exception $exception)
        {
            return view('error', compact('exception'));
        }
    }

    public function editManga($id)
    {
        try
        {
            $serviceG=new GenreService();
            $genres=$serviceG->getListGenres();

            $serviced=new DessinateurService();
            $dessinateurs=$serviced->getListDessinateur();

            $services=new ScenaristeService();
            $scenaristes=$services->getListScenariste();

            $service=new MangaService();
            $manga=$service->getManga($id);//ici ca ne reconnait pas jsp pourquoi?


            return view('formManga',compact('genres','manga','dessinateurs','scenaristes'));

        }
        catch(\Exception $exception)
        {
            return view('error', compact('exception'));
        }

    }

    public function removeManga($id_manga)
    {
        $service = new MangaService();
        $service->deleteManga($id_manga);
        return redirect(route('listMangas'));
    }

    public function showManga(Manga $manga)
    {
        $serviceG=new GenreService();
        $genres=$serviceG->getListGenres();

        $serviceD=new DessinateurService();
        $dessinateurs=$serviceD->getListDessinateur();

        $serviceS=new ScenaristeService();
        $scenaristes=$serviceS->getListScenariste();

        return view('formManga', compact('genres','dessinateurs', 'scenaristes','manga'));

    }

}
