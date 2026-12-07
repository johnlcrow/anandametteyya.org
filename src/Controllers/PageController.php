<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\Router;
use App\View;
use PDOException;

final class PageController
{
    public function home(): void
    {
        View::render('pages/home', [
            'title' => 'Home',
        ]);
    }

    public function about(): void
    {
        View::render('pages/about', [
            'title' => 'About',
        ]);
    }

    /** Serve a published page from the database by its slug. */
    public function show(string $slug): void
    {
        if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
            Router::notFound();
        }

        try {
            $page = Database::fetch(
                'SELECT title, summary, body, updated_at
                   FROM pages
                  WHERE slug = :slug AND is_published = 1',
                ['slug' => $slug]
            );
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            http_response_code(503);
            View::render('errors/503', ['title' => 'Temporarily unavailable']);
            return;
        }

        if ($page === null) {
            Router::notFound();
        }

        View::render('pages/show', [
            'title' => $page['title'],
            'page'  => $page,
        ]);
    }
}
