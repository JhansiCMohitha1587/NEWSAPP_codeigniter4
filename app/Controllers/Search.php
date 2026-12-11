<?php
namespace App\Controllers;

use App\Models\ArticleModel;

class Search extends BaseController
{
    public function index()
    {
        $keyword = trim($this->request->getGet('q') ?? '');

        $articleModel = new ArticleModel();

        $articles = [];

        if ($keyword !== '') {
            $articles = $articleModel
                ->groupStart()
                    ->like('title', $keyword)
                    ->orLike('content', $keyword)
                ->groupEnd()
                ->orderBy('created_at', 'DESC')
                ->findAll();
        }

        return view('search', [
            'articles' => $articles,
            'keyword' => $keyword
        ]);
    }
}
