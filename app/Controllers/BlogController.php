<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Seo;
use App\Models\Post;

final class BlogController extends Controller
{
    private const PER_PAGE = 9;

    public function index(): void
    {
        $category = str_input('category');
        $query    = str_input('q');
        $page     = $this->page();

        if ($category !== '' && !isset(Post::CATEGORIES[$category])) {
            $category = '';
        }

        $result = Post::publishedList(
            $category !== '' ? $category : null,
            self::PER_PAGE,
            $page,
            $query !== '' ? $query : null
        );

        $total = $result['total'];
        $pages = (int) max(1, (int) ceil($total / self::PER_PAGE));
        $label = $category !== '' ? Post::categoryLabel($category) : null;

        $this->seo([
            'title' => $label
                ? $label . ' — Travel Blog & Guides'
                : 'Travel Blog & Guides — Honest Advice from Kathmandu',
            'description' => $label
                ? 'Articles on ' . strtolower($label) . ' from the Mega Plus travel desk — written by the consultants who book these trips every week.'
                : 'Destination guides, visa explainers, budget breakdowns and seasonal advice from working travel consultants in Kathmandu. Practical, current and specific to travellers from Nepal.',
            'image'  => '/assets/img/blog/blog-visa-guide.jpg',
            'robots' => ($page > 1 || $query !== '') ? 'noindex, follow' : null,
        ], array_filter([
            'Blog' => '/blog',
            (string) $label => $label !== null ? '/blog?category=' . urlencode($category) : null,
        ]));

        if ($page === 1 && $query === '') {
            Seo::addSchema([
                '@context'        => 'https://schema.org',
                '@type'           => 'Blog',
                'name'            => 'Mega Plus Travel Journal',
                'url'             => absolute_url('/blog'),
                'publisher'       => ['@id' => absolute_url('/') . '#organization'],
                'blogPost'        => array_map(static fn (array $p) => [
                    '@type'         => 'BlogPosting',
                    'headline'      => $p['title'],
                    'url'           => absolute_url('/blog/' . $p['slug']),
                    'datePublished' => date('c', strtotime((string) ($p['published_at'] ?: $p['created_at']))),
                ], array_slice($result['items'], 0, 10)),
            ]);
        }

        $this->render('pages/blog', [
            'posts'      => $result['items'],
            'total'      => $total,
            'page'       => $page,
            'pages'      => $pages,
            'category'   => $category,
            'query'      => $query,
            'categories' => Post::CATEGORIES,
            'counts'     => Post::categoryCounts(),
            'popular'    => Post::latest(5),
            'baseQuery'  => $this->queryWithout(['page']),
        ]);
    }

    public function show(array $args): void
    {
        $post = Post::publishedSlug((string) ($args['slug'] ?? ''));
        if (!$post) {
            $this->notFound('That article is not here. It may have been renamed — the blog index should have what you are after.');
        }

        Post::increment((int) $post['id'], 'views');

        $image   = $post['image'] ?: '/assets/img/blog/blog-visa-guide.jpg';
        $summary = $post['meta_description'] ?: excerpt(strip_tags((string) $post['excerpt']), 250);

        $this->seo([
            'title'       => ($post['meta_title'] ?: $post['title']) . ' — Mega Plus Tours and Travels',
            'description' => $summary,
            'image'       => $image,
            'type'        => 'article',
        ], [
            'Blog'                   => '/blog',
            (string) $post['title']  => '/blog/' . $post['slug'],
        ]);

        Seo::addSchema([
            '@context'         => 'https://schema.org',
            '@type'            => 'BlogPosting',
            'headline'         => $post['title'],
            'description'      => $summary,
            'image'            => absolute_url($image),
            'datePublished'    => date('c', strtotime((string) ($post['published_at'] ?: $post['created_at']))),
            'dateModified'     => date('c', strtotime((string) ($post['updated_at'] ?: $post['published_at'] ?: $post['created_at']))),
            'author'           => ['@type' => 'Organization', 'name' => $post['author'] ?: config('app.name')],
            'publisher'        => ['@id' => absolute_url('/') . '#organization'],
            'mainEntityOfPage' => absolute_url('/blog/' . $post['slug']),
            'articleSection'   => Post::categoryLabel((string) $post['category']),
            'wordCount'        => str_word_count(strip_tags((string) $post['content'])),
        ]);

        $minutes = (int) $post['read_minutes'] > 0
            ? (int) $post['read_minutes']
            : Post::readingMinutes((string) $post['content']);

        $this->render('pages/blog-show', [
            'post'    => $post,
            'related' => Post::related($post, 3),
            'latest'  => Post::latest(5),
            'minutes' => $minutes,
        ]);
    }
}
