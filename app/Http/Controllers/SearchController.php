<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Commodity;
use App\Models\Gallery;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function searchResult(Request $request) {
        $qry = strtolower(preg_replace('/[^A-Za-z0-9\- ]/', '', $request['query']));
        $resultArticle = Article::where('status', 'published')
            ->where(function ($query) use ($qry) {
                $query->whereRaw("Lower(title) LIKE '%".$qry."%'")
                    ->orWhereRaw("Lower(excerpt) LIKE '%".$qry."%'")
                    ->orWhereRaw("Lower(body) LIKE '%".$qry."%'");
            })->orderBy('published_at', 'desc')
            ->select(['title', 'slug', 'excerpt', 'headline_image'])
            ->get();
        // dd($resultArticle);
        $resultGallery = Gallery::where('status', 'published')
            ->where(function ($query) use ($qry) {
                $query->whereRaw("Lower(title) LIKE '%".$qry."%'")
                    ->orWhereRaw("Lower(description) LIKE '%".$qry."%'");
            })->orderBy('published_at', 'desc')
            ->select(['title', 'slug', 'description', 'headline_image'])
            ->get();
        $resultCommodity = Commodity::where('status', 'published')
            ->where(function ($query) use ($qry) {
                $query->whereRaw("Lower(name) LIKE '%".$qry."%'")
                    ->orWhereRaw("Lower(description) LIKE '%".$qry."%'");
            })->orderBy('published_at', 'desc')
            ->select(['id', 'name', 'description', 'photo'])
            ->get();
        return view('search_result', [
            'page_title' => trans('Hasil Pencarian'),
            'breadcrumb' => trans('Hasil Pencarian'),
            'query' => $qry,
            'article' => $resultArticle,
            'gallery' => $resultGallery,
            'commodity' => $resultCommodity,
        ]);
    }
}
