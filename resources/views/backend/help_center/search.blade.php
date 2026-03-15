@extends('backend.layout.main')
@section('content')

<!-- Breadcrumbs -->
<div class="breadcrumb-section" style="align-self: stretch; height: 32px; padding-left: 20px; padding-right: 20px; padding-top: 4px; padding-bottom: 4px; background: #F3F4F6; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; display: inline-flex; width: 100%; margin: 0; margin-top: 0; border-bottom: 1px solid #e5e7eb;">
    <div style="justify-content: flex-start; align-items: center; gap: 8px; display: inline-flex">
        <div style="justify-content: center; display: flex; flex-direction: column; color: #6A7282; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">MENU</div>
        <div style="width: 16px; height: 16px; position: relative; display: flex; align-items: center; justify-content: center">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 4L10 8L6 12" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div style="height: 20px; padding-left: 8px; padding-right: 8px; padding-top: 6px; padding-bottom: 6px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); overflow: hidden; border-radius: 4px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; gap: 2px; display: flex">
            <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">SYSTEM</div>
        </div>
        <div style="width: 16px; height: 16px; position: relative; display: flex; align-items: center; justify-content: center">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 4L10 8L6 12" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div style="height: 20px; padding-left: 8px; padding-right: 8px; padding-top: 6px; padding-bottom: 6px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); overflow: hidden; border-radius: 4px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; gap: 2px; display: flex">
            <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">HELP CENTER</div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        .help-cards-grid-responsive {
            grid-template-columns: 1fr !important;
        }
        .help-center-title-responsive {
            font-size: 24px !important;
            line-height: 32px !important;
        }
        .help-center-container-responsive {
            padding: 16px !important;
        }
    }
</style>

<div class="help-center-container-responsive" style="padding: 24px 20px; background: #fff; min-height: calc(100vh - 200px);">
    <div style="margin-bottom: 32px;">
        <!-- Header Row: Back Button + Search Bar + Action Buttons -->
        <div class="search-results-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
            <!-- Back to Help Center Button -->
            <a href="{{ route('help-center.index') }}" style="display: inline-flex; align-items: center; padding: 10px 16px; background: #fff; color: #6A7282; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; border: 1px solid #D1D5DB; border-radius: 6px; transition: all 0.2s ease; white-space: nowrap; text-decoration: none; flex-shrink: 0;"
               onmouseover="this.style.backgroundColor='#F3F4F6'; this.style.borderColor='#9CA3AF';"
               onmouseout="this.style.backgroundColor='#fff'; this.style.borderColor='#D1D5DB';">
                <svg style="width: 16px; height: 16px; margin-right: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 4L6 8L10 12" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Back to Help Center
            </a>

            <!-- Search Bar in Center -->
            <div style="flex: 1; max-width: 500px; margin: 0 16px;">
                <form id="searchResultsSearchForm" action="{{ route('help-center.search') }}" method="GET" style="width: 100%;">
                    <div style="display: flex; align-items: center; background: #fff; border: 1px solid #D1D5DB; border-radius: 8px; padding: 0; overflow: hidden; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); transition: border-color 0.2s ease;" onmouseover="this.style.borderColor='#9CA3AF';" onmouseout="this.style.borderColor='#D1D5DB';">
                        <div style="padding: 12px; display: flex; align-items: center;">
                            <svg style="width: 18px; height: 18px; color: #6A7282;" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.5 17.5L12.5001 12.5M14.1667 8.33333C14.1667 11.555 11.555 14.1667 8.33333 14.1667C5.11167 14.1667 2.5 11.555 2.5 8.33333C2.5 5.11167 5.11167 2.5 8.33333 2.5C11.555 2.5 14.1667 5.11167 14.1667 8.33333Z" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <input type="text" id="searchResultsSearchInput" name="q" placeholder="Search articles..." style="border: none; outline: none; padding: 12px 0; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; background: transparent; flex: 1;" value="{{ $query }}">
                        <button type="submit" id="searchResultsSearchBtn" style="background: #2563EB; color: #fff; border: none; padding: 12px 16px; cursor: pointer; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; transition: background-color 0.2s ease; display: flex; align-items: center; gap: 6px;" onmouseover="this.style.backgroundColor='#1D4ED8';" onmouseout="this.style.backgroundColor='#2563EB';">
                            <span class="search-text">Search</span>
                            <span class="search-loading" style="display: none;">
                                <svg style="width: 12px; height: 12px; animation: spin 1s linear infinite;" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity="0.3"></circle>
                                    <path d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" fill="currentColor"></path>
                                </svg>
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Action Buttons -->
            <div class="header-buttons-mobile" style="display: flex; gap: 12px; align-items: center; flex-shrink: 0;">
            <a href="{{ route('help-center.tickets') }}"
               style="display: inline-flex; align-items: center; padding: 10px 20px; background: #fff; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; border: 1px solid #D1D5DB; border-radius: 6px; transition: all 0.2s ease; white-space: nowrap; text-decoration: none;"
               onmouseover="this.style.backgroundColor='#F3F4F6'; this.style.borderColor='#9CA3AF';"
               onmouseout="this.style.backgroundColor='#fff'; this.style.borderColor='#D1D5DB';">
                <svg style="width: 16px; height: 16px; margin-right: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2 4H14M2 8H14M2 12H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                My Tickets
            </a>
            <a href="{{ route('help-center.ticket.create') }}"
               style="display: inline-flex; align-items: center; padding: 10px 20px; background: #2563EB; color: #fff; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; border: none; border-radius: 6px; transition: background-color 0.2s ease; white-space: nowrap; text-decoration: none; cursor: pointer;"
               onmouseover="this.style.backgroundColor='#1D4ED8';"
               onmouseout="this.style.backgroundColor='#2563EB';">
                <svg style="width: 16px; height: 16px; margin-right: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Create Support Ticket
            </a>
            </div>
        </div>

        <!-- Search Results Title -->
        <div style="text-align: center; margin-bottom: 24px;">
            <h1 style="color: #030712; font-size: 28px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 36px; margin: 0;">
                Search Results
                @if(!empty($query))
                    <span style="color: #6A7282; font-size: 20px; font-weight: 400;">for "{{ $query }}"</span>
                @endif
            </h1>
        </div>

        <style>
            @media (max-width: 1024px) {
                .search-results-header {
                    flex-direction: column !important;
                    gap: 16px !important;
                }
                .search-results-header > div:nth-child(2) {
                    order: -1 !important;
                    max-width: 100% !important;
                    margin: 0 !important;
                }
            }
            @media (max-width: 768px) {
                .header-buttons-mobile {
                    flex-direction: column !important;
                    width: 100% !important;
                    gap: 8px !important;
                }
                .header-buttons-mobile a {
                    width: 100% !important;
                    justify-content: center !important;
                }
                .search-results-header {
                    flex-direction: column !important;
                    gap: 12px !important;
                }
                .search-results-header > div:nth-child(2) {
                    max-width: 100% !important;
                    margin: 0 !important;
                }
            }
        </style>

    @if(session('success'))
        <div style="background: #D1FAE5; border: 1px solid #10B981; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; color: #065F46; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #FEE2E2; border: 1px solid #EF4444; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; color: #991B1B; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif;">
            {{ session('error') }}
        </div>
    @endif

    @if(!empty($query))
        @if(count($searchResults) > 0)
            <div style="margin-bottom: 32px;">
                <p style="color: #6A7282; font-size: 16px; font-family: 'Geist', 'Inter', sans-serif; margin: 0;">
                    Found {{ count($searchResults) }} result{{ count($searchResults) !== 1 ? 's' : '' }} for "{{ $query }}"
                </p>
            </div>

            <div class="help-cards-grid-responsive" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                @foreach($searchResults as $article)
                    <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 8px; padding: 20px; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); transition: box-shadow 0.2s ease, border-color 0.2s ease;" onmouseover="this.style.boxShadow='0px 4px 6px rgba(44, 54, 53, 0.08)'; this.style.borderColor='#D1D5DB';" onmouseout="this.style.boxShadow='0px 1px 1.5px rgba(44, 54, 53, 0.03)'; this.style.borderColor='#E5E7EB';">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                            <h3 style="color: #030712; font-size: 18px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 24px; margin: 0;">{{ $article['title'] ?? 'Untitled Article' }}</h3>
                        </div>
                        <div style="margin-bottom: 16px;">
                            @if(isset($article['body']) && !empty($article['body']))
                                <p style="color: #6A7282; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; line-height: 20px; margin: 0; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    {!! Str::limit(strip_tags($article['body']), 200) !!}
                                </p>
                            @endif
                        </div>
                        <a href="{{ route('help-center.show', $article['id']) }}" style="display: inline-flex; align-items: center; color: #2563EB; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; line-height: 20px; text-decoration: none; transition: color 0.2s ease;" onmouseover="this.style.color='#1D4ED8';" onmouseout="this.style.color='#2563EB';">
                            <span>Read more</span>
                            <svg style="width: 16px; height: 16px; flex-shrink: 0; transition: transform 0.2s ease; margin-left: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" onmouseover="this.style.transform='translateX(4px)';" onmouseout="this.style.transform='translateX(0)';">
                                <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 60px 20px;">
                <div style="margin-bottom: 24px;">
                    <svg style="width: 64px; height: 64px; color: #D1D5DB;" width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 21L16.5 16.5M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 style="color: #030712; font-size: 24px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 32px; margin-bottom: 8px;">No results found</h3>
                <p style="color: #6A7282; font-size: 16px; font-family: 'Geist', 'Inter', sans-serif; margin-bottom: 24px;">We couldn't find any articles matching "{{ $query }}". Try different keywords or check the spelling.</p>
                <div style="display: flex; gap: 12px; justify-content: center;">
                    <a href="{{ route('help-center.index') }}" style="display: inline-flex; align-items: center; padding: 12px 24px; background: #2563EB; color: #fff; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; border: none; border-radius: 6px; transition: background-color 0.2s ease; text-decoration: none;" onmouseover="this.style.backgroundColor='#1D4ED8';" onmouseout="this.style.backgroundColor='#2563EB';">
                        Browse All Articles
                    </a>
                    <a href="{{ route('help-center.ticket.create') }}" style="display: inline-flex; align-items: center; padding: 12px 24px; background: #fff; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; border: 1px solid #D1D5DB; border-radius: 6px; transition: all 0.2s ease; text-decoration: none;" onmouseover="this.style.backgroundColor='#F3F4F6'; this.style.borderColor='#9CA3AF';" onmouseout="this.style.backgroundColor='#fff'; this.style.borderColor='#D1D5DB';">
                        Contact Support
                    </a>
                </div>
            </div>
        @endif
    @else
        <div style="text-align: center; padding: 60px 20px;">
            <p style="color: #6A7282; font-size: 16px; font-family: 'Geist', 'Inter', sans-serif;">Please enter a search term to find articles.</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Search functionality on search results page
        const searchForm = $('#searchResultsSearchForm');
        const searchInput = $('#searchResultsSearchInput');
        const searchBtn = $('#searchResultsSearchBtn');

        // Function to show loading state
        function showSearchLoading() {
            searchBtn.prop('disabled', true);
            searchBtn.find('.search-text').hide();
            searchBtn.find('.search-loading').show();
        }

        // Function to hide loading state
        function hideSearchLoading() {
            searchBtn.prop('disabled', false);
            searchBtn.find('.search-text').show();
            searchBtn.find('.search-loading').hide();
        }

        // Handle Enter key in search input
        searchInput.on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                const query = $(this).val().trim();
                if (query.length > 0) {
                    showSearchLoading();
                    searchForm.submit();
                }
            }
        });

        // Handle form submission
        searchForm.on('submit', function(e) {
            const query = searchInput.val().trim();
            if (query.length === 0) {
                e.preventDefault();
                searchInput.focus();
                return false;
            }
            showSearchLoading();
        });

        // Clear search when going back to help center
        $('a[href*="help-center"][href*="index"]').on('click', function() {
            // This will naturally clear the search by going to the index page
        });
    });
</script>
@endpush

@endsection
