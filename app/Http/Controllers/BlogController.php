<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Stichoza\GoogleTranslate\GoogleTranslate;
use DB;
use Session;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $search = "";
        $limit = 5;
        if ($request->has('search')) {
            $search = $request->input('search');
            if (trim($search) != '') {
                $data = Blog::where('nombre', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('telefono', 'like', "%$search%")->get();
            } else {
                $data = Blog::all();
            }
        } else {
            $data = Blog::all();
        }
        $currentPage = paginator::resolveCurrentPage() - 1;
        $perPage = $limit;
        $currentPageSearchResult = $data->slice($currentPage * $perPage, $perPage)->all();
        $data = new LengthAwarePaginator($currentPageSearchResult, count($data),$perPage);
        return view('admin.pages.blogs.index', ['data'=> $data, 'search'=> $search, 'page'=> $currentPage]);
    }

    public function create(){
        $categoria=Categoria::pluck('nombre','id');
//        dd($categoria);
        return view('admin.pages.blogs.create',compact('categoria'));
    }

    public function upload(Request $request){
        try {
            if($request->file('imagen')!=null){
                DB::beginTransaction();
                $namefile = 'Blog_';
                $ext_file = array('jpg', 'png', 'jpeg');
                $value = $this->loadimage($request,'imagen',$ext_file,1000,1000,2000000,$namefile,'blogs/imagenes');
                if ($value === 'tamano' || $value === 'formato' || $value === 'existencia' || $value === 'dimension') {
                    Session::flash('status', 'La imagen del blog no pudo ser guardada, ya que representa un problema de :) '.$value);
                    Session::flash('status_type', 'warning');
                    return back()->withInput();
                }
                $categoria = Categoria::find($request['categoria_id']);

                $tr = new GoogleTranslate('en');
                $translatedTitle = $tr->translate($request['titulo']);
                $translatedText = $tr->translate($request['texto']);
                $translatedCategory =$tr->translate($categoria->nombre);

                $data = [
                    'categoria' => $categoria->nombre,
                    'titulo' => $request['titulo'],
                    'texto' => $request['texto'],
                    'imagen' => $value,
                    'textoTraduccion' => $translatedText,
                    'tituloTraduccion' => $translatedTitle,
                    'categoriaTraduccion' => $translatedCategory,
                ];
                $blog = new Blog($data);
                $blog->save();
                DB::commit();
                Session::flash('status', "Se ha agregado correctamente el registro");
                Session::flash('status_type', 'success');
                return redirect(route('blog.index'));
            }
            else {
                Session::flash('status', 'Faltan datos');
                Session::flash('status_type', 'warning');
                return back()->withInput();
            }
            }
        catch(\Illuminate\Database\QueryException $ex){
            DB::rollBack();
            Session::flash('status', $ex->getMessage());
            Session::flash('status_type', 'error-Query');
            return back();
            }
        catch(\Exception $e)
            {
            DB::rollBack();
            Session::flash('status', $e->getMessage());
            Session::flash('status_type', 'error');
            return back();
            }
    }

    public function show($id){
        $data= blog::findOrFail($id);
        return view('admin.pages.blogs.show', ['data'=>$data]);
        }

    public function edit($id){
        $categoria=Categoria::pluck('nombre','id');
        $data= blog::findOrFail($id);
        return view('admin.pages.blogs.edit', ['blog'=>$data, 'categoria'=>$categoria]);
    }

    public function update(Request $request, $id){
        $input = $request->all();
        $input['texto'] = nl2br(e($input['texto']));
        try{
            if ($request->file('imagen')!=null){
                DB::beginTransaction();
                $namefile = 'Blog_';
                $ext_file = array('jpg', 'png', 'jpeg');
                $value = $this->loadimage($request,'imagen',$ext_file,1000,1000,2000000,$namefile,'blogs/imagenes');
                if ($value === 'tamano' || $value === 'formato' || $value === 'existencia' || $value === 'dimension') {
                    Session::flash('status', 'La imagen del blog no pudo ser guardada, ya que representa un problema de :) '.$value);
                    Session::flash('status_type', 'warning');
                    return back()->withInput();
                }
                $categoria = Categoria::find($request['categoria_id']);

                $tr = new GoogleTranslate('en');
                $translatedTitle = $tr->translate($request['titulo']);
                $translatedText = $tr->translate($request['texto']);
                $translatedCategory =$tr->translate($categoria->nombre);

                $data=[
                    'categoria' => $categoria->nombre,
                    'titulo' => $request['titulo'],
                    'texto' => $request['texto'],
                    'imagen' => $value,
                    'textoTraduccion' => $translatedText,
                    'tituloTraduccion' => $translatedTitle,
                    'categoriaTraduccion' => $translatedCategory,
                ];
                $blog = blog::findOrFail($id);
                $blog->update($data);
                DB::commit();
                Session::flash('status', "Se ha modificado correctamente el registro");
                Session::flash('status_type', 'success');
                return redirect(route('blog.index'));
            }
            else{
                $categoria = Categoria::find($request['categoria_id']);

                $tr = new GoogleTranslate('en');
                $translatedTitle = $tr->translate($request['titulo']);
                $translatedText = $tr->translate($request['texto']);
                $translatedCategory =$tr->translate($categoria->nombre);

                $data=[
                    'categoria' => $categoria->nombre,
                    'titulo' => $request['titulo'],
                    'texto' => $request['texto'],
                    'textoTraduccion' => $translatedText,
                    'tituloTraduccion' => $translatedTitle,
                    'categoriaTraduccion' => $translatedCategory,
                ];
                $blog = blog::findOrFail($id);
                $blog->update($data);
                DB::commit();
                Session::flash('status', "Se ha modificado correctamente el registro");
                Session::flash('status_type', 'success');
                return redirect(route('blog.index'));
            }

        }catch(\Illuminate\Database\QueryException $ex){
            DB::rollBack();
            Session::flash('status', $ex->getMessage());
            Session::flash('status_type', 'error-Query');
            return back();
        }catch(\Exception $e)
        {
            DB::rollBack();
            Session::flash('status', $e->getMessage());
            Session::flash('status_type', 'error');
            return back();
        }
    }

    public function delete($id){
        $data= blog::findOrFail($id);
        return view('admin.pages.blogs.delete', ['data'=>$data]);
    }
    public function destroy($id){
        try {
            DB::beginTransaction();
            $blog= blog::findOrFail($id);
            $blog->delete();
            DB::commit();
            Session::flash('status', "Se ha eliminado correctamente el blog");
            Session::flash('status_type', 'success');
            return redirect(route('blog.index'));

        }catch(\Illuminate\Database\QueryException $ex){
            DB::rollBack();
            Session::flash('status', $ex->getMessage());
            Session::flash('status_type', 'error-Query');
            return back();
        }catch(\Exception $e)
        {
            DB::rollBack();
            Session::flash('status', $e->getMessage());
            Session::flash('status_type', 'error');
            return back();
        }
    }

    function loadimage($request, $nameimg, $mimearray, $min, $max, $maxweight, $nameimage, $urlimage){
        if ($request->file($nameimg) != null) {
            $extension = strtolower($request->file($nameimg)->getClientOriginalExtension());
            if (in_array($extension, $mimearray)){
                $size = getimagesize($request->file($nameimg));
                if ($size[0] <= $min && $size[1] <=$max){
                    $weight = $_FILES[$nameimg]['size'];
                    if ($weight < $maxweight) {
                        //guardamos la imagen
                        $name = $nameimage . date("d") . date("H") . date("i") . date("s") . '.' . $extension;
                        $path = public_path($urlimage);//obtenemos la ruta del archivo
                        $request->file($nameimg)->move($path, $name);
                        $value = $name;
                        return $value;
                    } else {return 'tamano';}
                }else {return 'dimension';}
            } else {return 'formato';}
        }else {return 'existencia';}
    }
}
