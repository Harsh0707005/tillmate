<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class HelpCenterController extends Controller
{
    private $zendeskEmail = 'harsh@usetillmate.com';
    private $zendeskApiToken = '9LNjndaRajfMGQ9d5jNfS6y6QXY6XcpxMVDAdIU8';
    private $zendeskBaseUrl = 'https://tillmate.zendesk.com/api/v2/help_center';

    /**
     * Fetch articles from Zendesk API
     */
    private function fetchZendeskArticles($sectionId = null)
    {
        $cacheKey = 'zendesk_articles_' . ($sectionId ?? 'all');
        
        return Cache::remember($cacheKey, 3600, function () use ($sectionId) {
            $url = $this->zendeskBaseUrl . '/articles.json';
            if ($sectionId) {
                $url = $this->zendeskBaseUrl . '/sections/' . $sectionId . '/articles.json';
            }

            $response = Http::withBasicAuth($this->zendeskEmail . '/token', $this->zendeskApiToken)
                ->get($url);

            if ($response->successful()) {
                return $response->json();
            }

            return ['articles' => [], 'sections' => []];
        });
    }

    /**
     * Fetch sections from Zendesk API
     */
    private function fetchZendeskSections($categoryId = null)
    {
        $cacheKey = 'zendesk_sections_' . ($categoryId ?? 'all');
        
        return Cache::remember($cacheKey, 3600, function () use ($categoryId) {
            $url = $this->zendeskBaseUrl . '/sections.json';
            if ($categoryId) {
                $url = $this->zendeskBaseUrl . '/categories/' . $categoryId . '/sections.json';
            }

            $response = Http::withBasicAuth($this->zendeskEmail . '/token', $this->zendeskApiToken)
                ->get($url);

            if ($response->successful()) {
                return $response->json();
            }

            return ['sections' => []];
        });
    }

    /**
     * Fetch categories from Zendesk API
     */
    private function fetchZendeskCategories()
    {
        return Cache::remember('zendesk_categories', 3600, function () {
            $url = $this->zendeskBaseUrl . '/categories.json';

            $response = Http::withBasicAuth($this->zendeskEmail . '/token', $this->zendeskApiToken)
                ->get($url);

            if ($response->successful()) {
                return $response->json();
            }

            return ['categories' => []];
        });
    }

    /**
     * Fetch a single article by ID
     */
    private function fetchArticle($articleId)
    {
        $cacheKey = 'zendesk_article_' . $articleId;
        
        return Cache::remember($cacheKey, 3600, function () use ($articleId) {
            $url = $this->zendeskBaseUrl . '/articles/' . $articleId . '.json';

            $response = Http::withBasicAuth($this->zendeskEmail . '/token', $this->zendeskApiToken)
                ->get($url);

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        });
    }

    /**
     * Display the help center page with dynamic content from Zendesk
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Fetch categories and sections
            $categoriesData = $this->fetchZendeskCategories();
            $categories = $categoriesData['categories'] ?? [];

            // Organize sections by category
            $sectionsByCategory = [];
            foreach ($categories as $category) {
                $sectionsData = $this->fetchZendeskSections($category['id']);
                $sections = $sectionsData['sections'] ?? [];
                
                // Fetch articles for each section
                foreach ($sections as &$section) {
                    $articlesData = $this->fetchZendeskArticles($section['id']);
                    $section['articles'] = $articlesData['articles'] ?? [];
                }
                
                $sectionsByCategory[$category['id']] = [
                    'category' => $category,
                    'sections' => $sections
                ];
            }

            return view('backend.help_center.index', compact('sectionsByCategory'));
        } catch (\Exception $e) {
            \Log::error('Error fetching Zendesk data: ' . $e->getMessage());
            return view('backend.help_center.index', ['sectionsByCategory' => []]);
        }
    }

    /**
     * Display a single article
     *
     * @param int $articleId
     * @return \Illuminate\View\View
     */
    public function show($articleId)
    {
        try {
            $articleData = $this->fetchArticle($articleId);
            
            if (!$articleData || !isset($articleData['article'])) {
                abort(404, 'Article not found');
            }

            $article = $articleData['article'];
            
            return view('backend.help_center.show', compact('article'));
        } catch (\Exception $e) {
            \Log::error('Error fetching article: ' . $e->getMessage());
            abort(404, 'Article not found');
        }
    }
}
