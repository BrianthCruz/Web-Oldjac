<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Session;
use Illuminate\Support\Facades\Log;
use Stichoza\GoogleTranslate\GoogleTranslate;

class SitioController extends Controller
{
    public function home(){
        return view('sitio.pages.home');
    }
    public function about(){
        return view('sitio.pages.about');
    }
    public function areas(){
        return view('sitio.pages.areas');
    }
    public function contact(){
        return view('sitio.pages.contact');
    }
    public function blog(){
        $blog = blog::all();

        $currentPage = paginator::resolveCurrentPage() - 1;
        $limit = 5;
        $perPage = $limit;
        $currentPageSearchResult = $blog->slice($currentPage * $perPage, $perPage)->all();
        $blog = new LengthAwarePaginator($currentPageSearchResult, count($blog),$perPage);
        return view('sitio.pages.blog',['blog'=>$blog, 'page'=> $currentPage,]);
    }
    public function show($id)
    {
        $blog = Blog::findOrFail($id);
        return view('sitio.pages.showBlog', compact('blog'));
    }
    public function login(){
        return view('auth.login');
    }
    public function sendmessage(Request $request){

        if(trim($request['nombre']) != null && trim($request['apellido']) != null && trim($request['telefono']) != null && trim($request['email'])  != null
            && trim($request['estado']) != null && trim($request['empresa']) != null && trim($request['mensaje']) != null ) {
            try {
                $data = [
                    'nombre'=> trim($request['nombre']),
                    'apellido'=> trim($request['apellido']),
                    'telefono' => trim($request['telefono']),
                    'email' => trim($request['email']),
                    'estado' => trim($request['estado']),
                    'empresa' => trim($request['empresa']),
                    'mensaje' => trim($request['mensaje'])
                ];
                $mensaje=new Mensaje($data);
                $mensaje ->save();
                Session::flash('status', "Se ha agregado correctamente el registro");
                Session::flash('status_type', 'success');
                return redirect(route('contact'));
            }
            catch (\Exception $e){
                Log::error('Error al guardar el mensaje: '.$e->getMessage());

                Session::flash('status', "Se ha generado un error: " . $e->getMessage());
                Session::flash('status_type', 'danger');
                return redirect(route('contact'));
            }
        }
        else{
            Session::flash('status', "Faltan datos");
            Session::flash('status_type', 'warning');
            return redirect(route('contact'));
        }
    }
}
