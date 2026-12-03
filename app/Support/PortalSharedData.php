<?php

namespace App\Support;

use App\Models\Page;
use App\Models\PostCategory;
use App\Settings\GeneralSetting;

class PortalSharedData
{
    public function make(): array
    {
        $navbar = [
            'Berita' => PostCategory::query()
                ->get(['name', 'slug'])
                ->map(fn ($category) => [
                    'name' => $category->name,
                    'link' => '/posts/category/' . $category->slug,
                ])
                ->all(),
        ];

        $pages = Page::query()
            ->select(['id', 'page_category_id', 'title', 'slug'])
            ->with('pageCategory:id,name')
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', today())
            ->orderBy('created_at')
            ->get();

        foreach ($pages as $page) {
            $item = [
                'title' => $page->title,
                'link' => '/page/' . $page->slug,
            ];

            if ($page->pageCategory !== null) {
                $navbar[$page->pageCategory->name][] = $item;
            } else {
                $navbar[] = $item;
            }
        }

        return [
            'navbar' => $navbar,
            'footer' => app(GeneralSetting::class)->toArray(),
        ];
    }
}