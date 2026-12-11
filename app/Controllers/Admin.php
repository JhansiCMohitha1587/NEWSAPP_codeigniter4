<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Admin extends BaseController
{
    private function isAdmin()
    {
        return session()->get('logged_in') === true
            && session()->get('role') === 'admin';
    }

    public function dashboard()
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('login'));
        }

        $model = new ArticleModel();

        return view('admin/dashboard', [
            'totalArticles' => $model->countAll(),
            'latestArticles' => $model->orderBy('created_at', 'DESC')->findAll(5)
        ]);
    }

    public function articles()
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('login'));
        }

        $model = new ArticleModel();

        return view('admin/articles', [
            'articles' => $model->orderBy('created_at', 'DESC')->findAll()
        ]);
    }

    public function newArticle()
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('login'));
        }

        return view('admin/article_form', [
            'article' => null,
            'pageTitle' => 'Add Article',
            'formAction' => base_url('admin/articles/create')
        ]);
    }

    public function create()
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('login'));
        }

        $rules = [
            'title' => 'required|max_length[255]',
            'category' => 'required|max_length[100]',
            'content' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ArticleModel();
        $model->insert([
            'title' => trim($this->request->getPost('title')),
            'category' => trim($this->request->getPost('category')),
            'content' => $this->request->getPost('content')
        ]);

        return redirect()->to(base_url('admin/articles'))
            ->with('success', 'Article added successfully.');
    }

    public function edit($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('login'));
        }

        $article = (new ArticleModel())->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/article_form', [
            'article' => $article,
            'pageTitle' => 'Edit Article',
            'formAction' => base_url('admin/articles/update/' . $id)
        ]);
    }

    public function update($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('login'));
        }

        $model = new ArticleModel();
        $article = $model->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'title' => 'required|max_length[255]',
            'category' => 'required|max_length[100]',
            'content' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'title' => trim($this->request->getPost('title')),
            'category' => trim($this->request->getPost('category')),
            'content' => $this->request->getPost('content')
        ]);

        return redirect()->to(base_url('admin/articles'))
            ->with('success', 'Article updated successfully.');
    }

    public function delete($id)
    {
        if (!$this->isAdmin()) {
            return redirect()->to(base_url('login'));
        }

        $model = new ArticleModel();
        $article = $model->find($id);

        if ($article) {
            $model->delete($id);
        }

        return redirect()->to(base_url('admin/articles'))
            ->with('success', 'Article deleted.');
    }
}
