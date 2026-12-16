<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;

class NewsController extends PostController
{
    protected function postType(): string
    {
        return Post::TYPE_NEWS;
    }

    protected function routeName(): string
    {
        return 'admin.news';
    }

    protected function viewPath(): string
    {
        return 'admin.news';
    }

    protected function uploadFolder(): string
    {
        return 'berita';
    }

    protected function label(): string
    {
        return 'Berita';
    }
}
