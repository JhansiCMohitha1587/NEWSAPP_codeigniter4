<?php
namespace App\Controllers;

use App\Models\ArticleModel;

class Category extends BaseController
{
    public function show($category)
    {
        $category = urldecode($category);

        $articleModel = new ArticleModel();

        $articles = $articleModel
            ->where('category', $category)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('category', [
            'articles' => $articles,
            'category' => $category
        ]);
    }
}
