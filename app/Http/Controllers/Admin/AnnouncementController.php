<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;

class AnnouncementController extends PostController
{
    protected function postType(): string
    {
        return Post::TYPE_ANNOUNCEMENT;
    }

    protected function routeName(): string
    {
        return 'admin.announcements';
    }

    protected function viewPath(): string
    {
        return 'admin.announcements';
    }

    protected function uploadFolder(): string
    {
        return 'pengumuman';
    }

    protected function label(): string
    {
        return 'Pengumuman';
    }
}
