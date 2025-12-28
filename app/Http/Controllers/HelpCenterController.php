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
    private $zendeskTicketsUrl = 'https://tillmate.zendesk.com/api/v2/tickets';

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

    /**
     * Show the form for creating a new support ticket
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $user = auth()->user();
        return view('backend.help_center.create_ticket', compact('user'));
    }

    /**
     * Store a newly created support ticket in Zendesk
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'email' => 'required|email',
            'name' => 'required|string|max:255',
        ]);

        try {
            $user = auth()->user();
            
            // Prepare ticket data for Zendesk API
            $ticketData = [
                'ticket' => [
                    'subject' => $request->subject,
                    'comment' => [
                        'body' => $request->description
                    ],
                    'requester' => [
                        'name' => $request->name,
                        'email' => $request->email
                    ],
                    'type' => $request->type ?? 'question', // question, incident, problem, task
                    'priority' => $request->priority ?? 'normal', // urgent, high, normal, low
                ]
            ];

            // Create ticket via Zendesk API
            $response = Http::withBasicAuth($this->zendeskEmail . '/token', $this->zendeskApiToken)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($this->zendeskTicketsUrl . '.json', $ticketData);

            if ($response->successful()) {
                $ticket = $response->json()['ticket'];
                
                // Return JSON response for AJAX requests
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Support ticket created successfully! Ticket ID: #' . $ticket['id'],
                        'ticket_id' => $ticket['id']
                    ]);
                }
                
                return redirect()->route('help-center.index')
                    ->with('success', 'Support ticket created successfully! Ticket ID: #' . $ticket['id']);
            } else {
                \Log::error('Zendesk ticket creation failed: ' . $response->body());
                $errorMessage = 'Failed to create support ticket. Please try again later.';
                
                // Return JSON response for AJAX requests
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage
                    ], 422);
                }
                
                return redirect()->back()
                    ->withInput()
                    ->with('error', $errorMessage);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Return JSON response for validation errors
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Error creating Zendesk ticket: ' . $e->getMessage());
            $errorMessage = 'An error occurred while creating the support ticket. Please try again.';
            
            // Return JSON response for AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', $errorMessage);
        }
    }
}
