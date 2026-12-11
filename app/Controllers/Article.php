<?php
namespace App\Controllers;

use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Article extends BaseController
{
    public function show($id)
    {
        $articleModel = new ArticleModel();
        $article = $articleModel->find($id);

        if (!$article) {
            throw PageNotFoundException::forPageNotFound('Article not found');
        }

        return view('article_detail', [
            'article' => $article
        ]);
    }
}
