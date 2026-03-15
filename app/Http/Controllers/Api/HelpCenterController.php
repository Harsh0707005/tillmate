<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

/**
 * Help Center API for mobile app (articles, search, tickets).
 * Proxies Zendesk Help Center and Tickets API; tenant is resolved from domain/user.
 */
class HelpCenterController extends Controller
{
    private $zendeskEmail;
    private $zendeskApiToken;
    private $zendeskBaseUrl;
    private $zendeskTicketsUrl;

    public function __construct()
    {
        $subdomain = config('services.zendesk.subdomain', 'tillmate');
        $base = "https://{$subdomain}.zendesk.com/api/v2";
        $this->zendeskBaseUrl = "{$base}/help_center";
        $this->zendeskTicketsUrl = "{$base}/tickets";
        // Use env/config when set; fallback so app shows same articles as web help center
        $this->zendeskEmail = config('services.zendesk.email') ?: 'harsh@usetillmate.com';
        $this->zendeskApiToken = config('services.zendesk.token') ?: '9LNjndaRajfMGQ9d5jNfS6y6QXY6XcpxMVDAdIU8';
    }

    private function getTenantId()
    {
        if (function_exists('tenant') && tenant()) {
            return tenant()->id;
        }
        $host = request()->getHost();
        $subdomain = explode('.', $host)[0];
        if ($subdomain && $subdomain !== 'www' && $subdomain !== config('app.central_domain', 'www')) {
            return $subdomain;
        }
        return null;
    }

    private function auth()
    {
        return Http::withBasicAuth($this->zendeskEmail . '/token', $this->zendeskApiToken);
    }

    /**
     * GET help center index: categories -> sections -> articles
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        try {
            $tenantId = $this->getTenantId();
            $cachePrefix = 'zendesk_app_' . ($tenantId ?: 'default') . '_';

            $categoriesData = Cache::remember($cachePrefix . 'categories', 3600, function () {
                $response = $this->auth()->get($this->zendeskBaseUrl . '/categories.json');
                if (!$response->successful()) {
                    \Log::warning('HelpCenter API: Zendesk categories request failed', ['status' => $response->status(), 'body' => $response->body()]);
                    return ['categories' => []];
                }
                return $response->json();
            });
            $categories = $categoriesData['categories'] ?? [];

            $sectionsByCategory = [];
            foreach ($categories as $category) {
                $sectionsData = Cache::remember($cachePrefix . 'sections_' . $category['id'], 3600, function () use ($category) {
                    $response = $this->auth()->get($this->zendeskBaseUrl . '/categories/' . $category['id'] . '/sections.json');
                    if (!$response->successful()) {
                        return ['sections' => []];
                    }
                    return $response->json();
                });
                $sections = $sectionsData['sections'] ?? [];
                foreach ($sections as &$section) {
                    $articlesData = Cache::remember($cachePrefix . 'articles_' . $section['id'], 3600, function () use ($section) {
                        $response = $this->auth()->get($this->zendeskBaseUrl . '/sections/' . $section['id'] . '/articles.json');
                        if (!$response->successful()) {
                            return ['articles' => []];
                        }
                        return $response->json();
                    });
                    $section['articles'] = $articlesData['articles'] ?? [];
                }
                $sectionsByCategory[] = [
                    'category' => $category,
                    'sections' => $sections,
                ];
            }

            return response()->json([
                'success' => true,
                'sections_by_category' => $sectionsByCategory,
            ]);
        } catch (\Throwable $e) {
            \Log::error('HelpCenter API index: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to load help center', 'sections_by_category' => []], 500);
        }
    }

    /**
     * GET search?q=
     */
    public function search(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $query = $request->get('q', '');
        $searchResults = [];

        if (!empty(trim($query))) {
            try {
                $response = $this->auth()->get($this->zendeskBaseUrl . '/articles/search.json', ['query' => $query]);
                if ($response->successful()) {
                    $data = $response->json();
                    $searchResults = $data['results'] ?? [];
                }
            } catch (\Throwable $e) {
                \Log::error('HelpCenter API search: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'query' => $query,
            'search_results' => $searchResults,
        ]);
    }

    /**
     * GET article/{id}
     */
    public function article($articleId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        try {
            $response = $this->auth()->get($this->zendeskBaseUrl . '/articles/' . $articleId . '.json');
            if (!$response->successful()) {
                return response()->json(['success' => false, 'message' => 'Article not found'], 404);
            }
            $data = $response->json();
            $article = $data['article'] ?? null;
            if (!$article) {
                return response()->json(['success' => false, 'message' => 'Article not found'], 404);
            }
            return response()->json(['success' => true, 'article' => $article]);
        } catch (\Throwable $e) {
            \Log::error('HelpCenter API article: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Article not found'], 404);
        }
    }

    /**
     * GET tickets (tenant-filtered)
     */
    public function tickets(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return response()->json(['success' => true, 'tickets' => []]);
        }

        try {
            $response = $this->auth()->get($this->zendeskTicketsUrl . '.json', [
                'sort_by' => 'updated_at',
                'sort_order' => 'desc',
            ]);
            $tickets = [];
            if ($response->successful()) {
                $data = $response->json();
                $allTickets = $data['tickets'] ?? [];
                foreach ($allTickets as $ticket) {
                    $tags = $ticket['tags'] ?? [];
                    if (in_array('tenant_' . $tenantId, $tags)) {
                        $tickets[] = $ticket;
                    }
                }
            }
            return response()->json(['success' => true, 'tickets' => $tickets]);
        } catch (\Throwable $e) {
            \Log::error('HelpCenter API tickets: ' . $e->getMessage());
            return response()->json(['success' => false, 'tickets' => []], 500);
        }
    }

    /**
     * GET ticket/{id} with comments
     */
    public function showTicket(Request $request, $ticketId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return response()->json(['success' => false, 'message' => 'Tenant not identified'], 403);
        }

        try {
            $ticketResponse = $this->auth()->get($this->zendeskTicketsUrl . '/' . $ticketId . '.json');
            if (!$ticketResponse->successful()) {
                return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
            }
            $ticketData = $ticketResponse->json();
            $ticket = $ticketData['ticket'] ?? null;
            if (!$ticket) {
                return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
            }
            $tags = $ticket['tags'] ?? [];
            if (!in_array('tenant_' . $tenantId, $tags)) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $commentsResponse = $this->auth()->get($this->zendeskTicketsUrl . '/' . $ticketId . '/comments.json');
            $comments = [];
            if ($commentsResponse->successful()) {
                $commentsData = $commentsResponse->json();
                $comments = $commentsData['comments'] ?? [];
            }

            return response()->json([
                'success' => true,
                'ticket' => $ticket,
                'comments' => $comments,
            ]);
        } catch (\Throwable $e) {
            \Log::error('HelpCenter API showTicket: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
        }
    }

    /**
     * POST create ticket
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'email' => 'required|email',
            'name' => 'required|string|max:255',
        ]);

        $tenantId = $this->getTenantId();

        try {
            $ticketData = [
                'ticket' => [
                    'subject' => $request->subject,
                    'comment' => ['body' => $request->description],
                    'requester' => [
                        'name' => $request->name,
                        'email' => $request->email,
                    ],
                    'type' => $request->input('type', 'question'),
                    'priority' => $request->input('priority', 'normal'),
                ],
            ];
            if ($tenantId) {
                $ticketData['ticket']['tags'] = ['tenant_' . $tenantId];
            }

            $response = $this->auth()
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($this->zendeskTicketsUrl . '.json', $ticketData);

            if ($response->successful()) {
                $ticket = $response->json()['ticket'];
                return response()->json([
                    'success' => true,
                    'message' => 'Support ticket created successfully! Ticket ID: #' . $ticket['id'],
                    'ticket_id' => $ticket['id'],
                ]);
            }

            \Log::error('Zendesk ticket creation failed: ' . $response->body());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create support ticket. Please try again later.',
            ], 422);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            \Log::error('HelpCenter API store: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the support ticket.',
            ], 500);
        }
    }

    /**
     * POST ticket/{id}/reply
     */
    public function reply(Request $request, $ticketId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $request->validate(['comment' => 'required|string|min:10']);

        $tenantId = $this->getTenantId();
        if (!$tenantId) {
            return response()->json(['success' => false, 'message' => 'Tenant not identified'], 403);
        }

        try {
            $ticketResponse = $this->auth()->get($this->zendeskTicketsUrl . '/' . $ticketId . '.json');
            if (!$ticketResponse->successful()) {
                return response()->json(['success' => false, 'message' => 'Ticket not found'], 404);
            }
            $ticket = $ticketResponse->json()['ticket'] ?? null;
            if (!$ticket || !in_array('tenant_' . $tenantId, $ticket['tags'] ?? [])) {
                return response()->json(['success' => false, 'message' => 'Permission denied'], 403);
            }

            $response = $this->auth()
                ->withHeaders(['Content-Type' => 'application/json'])
                ->put($this->zendeskTicketsUrl . '/' . $ticketId . '.json', [
                    'ticket' => [
                        'comment' => [
                            'body' => $request->comment,
                            'public' => true,
                        ],
                    ],
                ]);

            if ($response->successful()) {
                return response()->json(['success' => true, 'message' => 'Reply added successfully']);
            }

            \Log::error('Zendesk reply failed: ' . $response->body());
            return response()->json(['success' => false, 'message' => 'Failed to add reply.'], 422);
        } catch (\Throwable $e) {
            \Log::error('HelpCenter API reply: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred.'], 500);
        }
    }
}
