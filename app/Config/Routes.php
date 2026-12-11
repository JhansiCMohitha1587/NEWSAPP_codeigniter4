<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('article/(:num)', 'Article::show/$1');
$routes->get('category/(:segment)', 'Category::show/$1');
$routes->get('search', 'Search::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');
$routes->get('signup', 'Auth::signup');
$routes->post('signup', 'Auth::createAccount');
$routes->get('logout', 'Auth::logout');
$routes->get('admin/dashboard', 'Admin::dashboard');

$routes->get('admin/articles', 'Admin::articles');
$routes->get('admin/articles/new', 'Admin::newArticle');
$routes->post('admin/articles/create', 'Admin::create');

$routes->get('admin/articles/edit/(:num)', 'Admin::edit/$1');
$routes->post('admin/articles/update/(:num)', 'Admin::update/$1');
$routes->post('admin/articles/delete/(:num)', 'Admin::delete/$1');
