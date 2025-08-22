<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index() {
        $data = Article::where('status','published')->paginate(5);
        $categories = Category::get();
        return view('article.index', [
            'page_title' => trans('Artikel'),
            'breadcrumb' => trans('Artikel'),
            'data' => $data,
            'categories' => $categories,
            'urlmanage' => '/article/manage',
            'ismanagedbyeditor' => true,
        ]);
    }

    public function show(Article $article) {
        return view('article.show', [
            'page_title' => $article->title,
            'breadcrumb' => trans('Artikel'),
            'article' => $article
        ]);
    }

    public function authorlist() {
        $data = User::select(['id','name'])
            ->addSelect(['cnt' => Article::selectRaw('COUNT(id)')->whereColumn('user_id', 'users.id')->take(1) ])
            ->addSelect(['cnt_published' => Article::selectRaw('COUNT(id)')->whereColumn('user_id', 'users.id')->where('status', 'published')->take(1) ])
            ->addSelect(['cnt_new' => Article::selectRaw('COUNT(id)')->whereColumn('user_id', 'users.id')->where('status', 'new')->take(1) ])
            ->orderBy('cnt', 'desc')
            ->paginate(5);
        return view('admin.author', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Penulis Artikel Teratas'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'author',
            'data' => $data,
        ]);
    }

    public function getlistarticle() {
        $data = Article::join("users", "articles.user_id", "users.id")->select("articles.id", "title", "name", DB::raw("published_at::timestamp::date"))->get();
        return response()->json($data);
    }

    public function getarticle($id) {
        $data = Article::join("users", "articles.user_id", "users.id")->where('articles.id', $id)->select("articles.id", "headline_image", "excerpt", "slug", "title", "name", DB::raw("published_at::timestamp::date"))->first();
        return response()->json($data);
    }
    
    public function manage() {
        switch (Auth::user()->role) {
            case "admin": $data = Article::paginate(5); break;
            case "editor": $data = Article::where('user_id', Auth::user()->id)->paginate(5); break;
        }
        return view('article.manage', [
            'page_title' => trans('Kelola Artikel'),
            'breadcrumb' => trans('Artikel').'|'.trans('Kelola Artikel'),
            'data' => $data,
        ]);
    }

    public function add() {
        $categories = Category::get();
        return view('article.add', [
            'page_title' => trans('Tambah Artikel'),
            'breadcrumb' => trans('Artikel').'|'.trans('Kelola Artikel'),
            'categories' => $categories
        ]);
    }

    public function store(Request $request) {
        $datval = new DataValidationController();
        $rules = [
            'title' => 'required',
            'slug' => 'required|unique:articles',
            'category_id' => 'required',
        ];
        $destinationPath = 'img/headline';
        $validatedData = $request->validate($rules);
        $validatedData['body'] = (strlen($request->body) ? $request->body : '-');
        $validatedData['user_id'] = Auth::user()->id;
        $validatedData['excerpt'] = $request->excerpt;
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        $file = $request->file('headline_image');
        if ($file) {
            $file->move($destinationPath, $file->getClientOriginalName());
            $validatedData['headline_image'] = $file->getClientOriginalName();
        } else $validatedData['headline_image'] = "";
        if (Auth::user()->role == "editor") {
            $validatedData['status'] = "new";
            $validatedData['published_at'] = null;
            $msg = trans('Data sudah berhasil ditambahkan, menunggu validasi dari admin');
        } else {
            $validatedData['status'] = "published";
            $validatedData['published_at'] = now();
            $msg = trans('Berhasil menambahkan artikel');
        }
        $id_article = Article::create($validatedData)->id;
        // [!!!] create DataValidation item
        if (Auth::user()->role == 'editor') {
            $param = array('id' => strval($id_article), 'type' => 'insert', 'detail' => $validatedData);
            $datval->genDataValidation('artikel', 'insert', json_encode($param));
        }
        return redirect('/article/manage')->with('successMsg', $msg);
    }

    public function upload(Request $request) {
        $destinationPath = 'img/article';
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $originName = $file->getClientOriginalName();
            $fileName = pathInfo($originName, PATHINFO_FILENAME);
            $ext = $file->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $ext;
            $file->move($destinationPath, $fileName);
            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $url = asset('img/article/' . $fileName);
            $msg = 'Image uploaded successfully';
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";

            @header('Content-type: text/html; charset=utf-8');
            echo $response;
        }
    }

    public function edit($id) {
        $data = Article::find($id);
        $categories = Category::get();
        return view('article.edit', [
            'page_title' => trans('Ubah Artikel'),
            'breadcrumb' => trans('Artikel').'|'.trans('Kelola Artikel'),
            'categories' => $categories,
            'data' => $data
        ]);
    }

    public function update(Request $request, $id) {
        // dd($request);
        $datval = new DataValidationController();
        $rules = [
            'title' => 'required',
            'slug' => 'required|unique:articles,slug,' . $id,
            'category_id' => 'required',
            'body' => 'required'
        ];
        $destinationPath = 'img/headline';
        $validatedData = $request->validate($rules);
        $validatedData['excerpt'] = $request->excerpt;
        $validatedData['modified_by'] = Auth::user()->username;
        $file = $request->file('headline_image');
        if ($file) {
            $file->move($destinationPath, $file->getClientOriginalName());
            $validatedData['headline_image'] = $file->getClientOriginalName();
        } else if ($request->cur_headline_image == '')
            $validatedData['headline_image'] = "";
        else $validatedData['headline_image'] = $request->cur_headline_image;
        if (Auth::user()->role == "editor") {
            $param = array('id' => $id, 'type' => 'update', 'detail' => $validatedData);
            $datval->genDataValidation('artikel', 'update', json_encode($param));
            $msg = trans('Menunggu validasi dari admin untuk perubahan data');
        } else {
            Article::find($id)->update($validatedData);
            $msg = trans('Berhasil mengubah artikel');
        }
        return redirect('/article/manage')->with('successMsg', $msg);
    }

    public function destroy($id) {
        $datval = new DataValidationController();
        if (Auth::user()->role == 'editor') {
            $param = array('id' => $id, 'type' => 'delete', 'detail' => '');
            $datval->genDataValidation('artikel', 'delete', json_encode($param));
            $msg = trans('Menunggu validasi dari admin untuk penghapusan data');
        } else {
            Article::destroy($id);
            $msg = trans('Berhasil menghapus artikel');
        }
        return redirect('/article/manage')->with('successMsg', $msg);
    }
}
