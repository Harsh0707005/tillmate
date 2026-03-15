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
        <!-- Header Row: Title + Buttons -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
            <h1 class="help-center-title-responsive" style="color: #030712; font-size: 32px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 40px; margin: 0;">Help Center</h1>
            <div class="header-buttons-mobile" style="display: flex; gap: 12px; align-items: center;">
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

        <!-- Search Bar - Full Width Row -->
        <div style="margin-bottom: 24px;">
            <form id="helpCenterSearchForm" action="{{ route('help-center.search') }}" method="GET" style="width: 100%; max-width: 600px; margin: 0 auto;">
                <style>
                    @media (max-width: 768px) {
                        #helpCenterSearchForm {
                            max-width: 100% !important;
                        }
                        #helpCenterSearchForm input[name="q"] {
                            font-size: 16px !important; /* Prevent zoom on iOS */
                        }
                        .header-buttons-mobile {
                            flex-direction: column !important;
                            width: 100% !important;
                            gap: 8px !important;
                        }
                        .header-buttons-mobile a {
                            width: 100% !important;
                            justify-content: center !important;
                        }
                    }
                </style>
                <div style="display: flex; align-items: center; background: #fff; border: 1px solid #D1D5DB; border-radius: 8px; padding: 0; overflow: hidden; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); transition: border-color 0.2s ease;" onmouseover="this.style.borderColor='#9CA3AF';" onmouseout="this.style.borderColor='#D1D5DB';">
                    <div style="padding: 14px; display: flex; align-items: center;">
                        <svg style="width: 20px; height: 20px; color: #6A7282;" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.5 17.5L12.5001 12.5M14.1667 8.33333C14.1667 11.555 11.555 14.1667 8.33333 14.1667C5.11167 14.1667 2.5 11.555 2.5 8.33333C2.5 5.11167 5.11167 2.5 8.33333 2.5C11.555 2.5 14.1667 5.11167 14.1667 8.33333Z" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <input type="text" id="helpCenterSearchInput" name="q" placeholder="Search articles..." style="border: none; outline: none; padding: 14px 0; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; background: transparent; flex: 1;" value="{{ request('q') }}">
                    <button type="submit" id="helpCenterSearchBtn" style="background: #2563EB; color: #fff; border: none; padding: 14px 20px; cursor: pointer; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; transition: background-color 0.2s ease; display: flex; align-items: center; gap: 8px;" onmouseover="this.style.backgroundColor='#1D4ED8';" onmouseout="this.style.backgroundColor='#2563EB';">
                        <span class="search-text">Search</span>
                        <span class="search-loading" style="display: none;">
                            <svg style="width: 14px; height: 14px; animation: spin 1s linear infinite;" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity="0.3"></circle>
                                <path d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" fill="currentColor"></path>
                            </svg>
                        </span>
                    </button>
                </div>
            </form>
        </div>

    </div>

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

    @if(isset($sectionsByCategory) && count($sectionsByCategory) > 0)
        @foreach($sectionsByCategory as $categoryData)
            @php
                $category = $categoryData['category'];
                $sections = $categoryData['sections'];
            @endphp
            
            @if(count($sections) > 0)
                <!-- Section Header -->
                <h2 style="color: #030712; font-size: 24px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 32px; margin-bottom: 20px; margin-top: 0;">{{ $category['name'] }}</h2>
                
                <div class="help-cards-grid-responsive" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 40px;">
                    @foreach($sections as $section)
                        @if(count($section['articles']) > 0)
                            <!-- Section Card -->
                            <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 8px; padding: 20px; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); transition: box-shadow 0.2s ease, border-color 0.2s ease;" onmouseover="this.style.boxShadow='0px 4px 6px rgba(44, 54, 53, 0.08)'; this.style.borderColor='#D1D5DB';" onmouseout="this.style.boxShadow='0px 1px 1.5px rgba(44, 54, 53, 0.03)'; this.style.borderColor='#E5E7EB';">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                                    <h3 style="color: #030712; font-size: 18px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 24px; margin: 0;">{{ $section['name'] }}</h3>
                                    <span style="color: #6A7282; font-size: 20px; cursor: pointer; padding: 4px; border-radius: 4px; transition: background-color 0.2s ease;" onmouseover="this.style.backgroundColor='#F3F4F6';" onmouseout="this.style.backgroundColor='transparent';">⋯</span>
                                </div>
                                <ul style="list-style: none; padding: 0; margin: 0; border-top: 1px solid #EFEFEF; padding-top: 16px;">
                                    @foreach($section['articles'] as $index => $article)
                                        <li style="margin-bottom: {{ $index === count($section['articles']) - 1 ? '0' : '12px' }};">
                                            <a href="{{ route('help-center.show', $article['id']) }}" style="display: flex; align-items: center; justify-content: space-between; color: #2563EB; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; line-height: 20px; text-decoration: none; padding: 8px 0; transition: color 0.2s ease;" onmouseover="this.style.color='#1D4ED8';" onmouseout="this.style.color='#2563EB';">
                                                <span>{{ $article['title'] }}</span>
                                                <svg style="width: 16px; height: 16px; flex-shrink: 0; transition: transform 0.2s ease; margin-left: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" onmouseover="this.style.transform='translateX(4px)';" onmouseout="this.style.transform='translateX(0)';">
                                                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        @endforeach
    @else
        <div style="text-align: center; padding: 40px 20px; color: #6A7282;">
            <p style="font-size: 16px; font-family: 'Geist', 'Inter', sans-serif;">No help articles available at the moment.</p>
        </div>
    @endif
</div>

<!-- Create Ticket Modal -->
<div class="modal fade" id="createTicketModal" tabindex="-1" role="dialog" aria-labelledby="createTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" style="border-radius: 8px; border: none;">
            <div class="modal-header" style="border-bottom: 1px solid #E5E7EB; padding: 20px 24px;">
                <h5 class="modal-title" id="createTicketModalLabel" style="color: #030712; font-size: 24px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; margin: 0;">Create Support Ticket</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="opacity: 0.6; font-size: 1.5rem; padding: 0; background: none; border: none; cursor: pointer;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <p style="color: #6A7282; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; margin-bottom: 24px;">Fill out the form below and our support team will get back to you as soon as possible.</p>

                <div id="ticketModalMessages"></div>

                <form id="createTicketForm" action="{{ route('help-center.ticket.store') }}" method="POST">
                    @csrf

                    <div style="margin-bottom: 20px;">
                        <label for="ticket_name" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Name <span style="color: #EF4444;">*</span></label>
                        <input type="text" id="ticket_name" name="name" value="{{ auth()->user()->name ?? '' }}" required
                               class="form-control" style="padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="ticket_email" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Email <span style="color: #EF4444;">*</span></label>
                        <input type="email" id="ticket_email" name="email" value="{{ auth()->user()->email ?? '' }}" required
                               class="form-control" style="padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="ticket_subject" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Subject <span style="color: #EF4444;">*</span></label>
                        <input type="text" id="ticket_subject" name="subject" value="{{ old('subject') }}" required placeholder="Brief description of your issue"
                               class="form-control" style="padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="ticket_type" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Ticket Type</label>
                        <select id="ticket_type" name="type" class="form-control" style="padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712;">
                            <option value="question" {{ old('type', 'question') == 'question' ? 'selected' : '' }}>Question</option>
                            <option value="incident" {{ old('type') == 'incident' ? 'selected' : '' }}>Incident</option>
                            <option value="problem" {{ old('type') == 'problem' ? 'selected' : '' }}>Problem</option>
                            <option value="task" {{ old('type') == 'task' ? 'selected' : '' }}>Task</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="ticket_priority" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Priority</label>
                        <select id="ticket_priority" name="priority" class="form-control" style="padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712;">
                            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label for="ticket_description" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Description <span style="color: #EF4444;">*</span></label>
                        <textarea id="ticket_description" name="description" rows="5" required placeholder="Please provide detailed information about your issue..."
                                  class="form-control" style="padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; resize: vertical;">{{ old('description') }}</textarea>
                        <p style="color: #6A7282; font-size: 12px; font-family: 'Geist', 'Inter', sans-serif; margin-top: 4px; margin-bottom: 0;">Minimum 10 characters required</p>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="cancelTicketBtn"
                                style="padding: 10px 20px; border: 1px solid #D1D5DB; border-radius: 6px; background: #fff; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500;">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitTicketBtn"
                                style="padding: 10px 20px; border: none; border-radius: 6px; background: #2563EB; color: #fff; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500;">
                            <span class="submit-text">Submit Ticket</span>
                            <span class="submit-loading" style="display: none;">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 14px; height: 14px; margin-right: 6px;"></span>
                                Submitting...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Search functionality
        const searchForm = $('#helpCenterSearchForm');
        const searchInput = $('#helpCenterSearchInput');
        const searchBtn = $('#helpCenterSearchBtn');
        const contentContainer = $('.help-center-container-responsive');
        const originalContent = contentContainer.html();

        // Function to show loading state
        function showSearchLoading(btnElement) {
            const targetBtn = btnElement || searchBtn;
            targetBtn.prop('disabled', true);
            targetBtn.find('.search-text, .ajax-search-text').hide();
            targetBtn.find('.search-loading, .ajax-search-loading').show();
        }

        // Function to hide loading state
        function hideSearchLoading(btnElement) {
            const targetBtn = btnElement || searchBtn;
            targetBtn.prop('disabled', false);
            targetBtn.find('.search-text, .ajax-search-text').show();
            targetBtn.find('.search-loading, .ajax-search-loading').hide();
        }

        // Function to perform search
        function performSearch(query, sourceBtn) {
            if (!query || query.trim().length === 0) {
                // Show original content if empty search
                contentContainer.html(originalContent);
                return;
            }

            showSearchLoading(sourceBtn);

            $.ajax({
                url: '{{ route("help-center.search") }}',
                method: 'GET',
                data: { q: query.trim() },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    // Update the page content with search results
                    // We need to replace the content area with the search results
                    if (response && response.html) {
                        // If the controller returns HTML directly
                        contentContainer.html(response.html);
                    } else {
                        // If we need to construct the HTML from data
                        updateContentWithSearchResults(query, response.searchResults || []);
                    }
                },
                error: function(xhr) {
                    console.error('Search error:', xhr);
                    // Show error message
                    const errorHtml = '<div style="background: #FEE2E2; border: 1px solid #EF4444; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; color: #991B1B; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif;">An error occurred while searching. Please try again.</div>';
                    const currentContent = contentContainer.html();
                    const headerContent = currentContent.split('<div style="margin-bottom: 32px;">')[0];
                    contentContainer.html(headerContent + errorHtml + '<div style="text-align: center; padding: 40px 20px;"><p style="color: #6A7282; font-size: 16px; font-family: \'Geist\', \'Inter\', sans-serif;">Please try searching again.</p></div>');
                },
                complete: function() {
                    hideSearchLoading(sourceBtn);
                }
            });
        }

        // Function to update content with search results
        function updateContentWithSearchResults(query, results) {
            let html = '';

            // Add search results header with separate rows for layout
            html += '<div style="margin-bottom: 32px;">';

            // First row: Back button (left) + Action buttons (right)
            html += '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 16px;">';
            html += '<!-- Back to Help Center Button (Left) -->';
            html += '<button onclick="showAllArticles()" style="display: inline-flex; align-items: center; padding: 10px 16px; background: #fff; color: #6A7282; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 500; border: 1px solid #D1D5DB; border-radius: 6px; transition: all 0.2s ease; white-space: nowrap; cursor: pointer;" onmouseover="this.style.backgroundColor=\'#F3F4F6\'; this.style.borderColor=\'#9CA3AF\';" onmouseout="this.style.backgroundColor=\'#fff\'; this.style.borderColor=\'#D1D5DB\';">';
            html += '<svg style="width: 16px; height: 16px; margin-right: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">';
            html += '<path d="M10 4L6 8L10 12" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
            html += '</svg>';
            html += 'Back to Help Center';
            html += '</button>';

            html += '<!-- Action Buttons (Right) -->';
            html += '<div class="header-buttons-mobile" style="display: flex; gap: 12px; align-items: center;">';
            html += '<a href="' + '{{ route("help-center.tickets") }}' + '" style="display: inline-flex; align-items: center; padding: 10px 20px; background: #fff; color: #030712; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 500; border: 1px solid #D1D5DB; border-radius: 6px; transition: all 0.2s ease; white-space: nowrap; text-decoration: none;" onmouseover="this.style.backgroundColor=\'#F3F4F6\'; this.style.borderColor=\'#9CA3AF\';" onmouseout="this.style.backgroundColor=\'#fff\'; this.style.borderColor=\'#D1D5DB\';">';
            html += '<svg style="width: 16px; height: 16px; margin-right: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">';
            html += '<path d="M2 4H14M2 8H14M2 12H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
            html += '</svg>';
            html += 'My Tickets';
            html += '</a>';
            html += '<a href="' + '{{ route("help-center.ticket.create") }}' + '" style="display: inline-flex; align-items: center; padding: 10px 20px; background: #2563EB; color: #fff; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 500; border: none; border-radius: 6px; transition: background-color 0.2s ease; white-space: nowrap; text-decoration: none; cursor: pointer;" onmouseover="this.style.backgroundColor=\'#1D4ED8\';" onmouseout="this.style.backgroundColor=\'#2563EB\';">';
            html += '<svg style="width: 16px; height: 16px; margin-right: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">';
            html += '<path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
            html += '</svg>';
            html += 'Create Support Ticket';
            html += '</a>';
            html += '</div>';
            html += '</div>';

            // Second row: Centered search bar
            html += '<div style="display: flex; justify-content: center; margin-bottom: 24px;">';
            html += '<div style="width: 100%; max-width: 500px;">';
            html += '<form id="ajaxSearchForm" style="width: 100%;">';
            html += '<div style="display: flex; align-items: center; background: #fff; border: 1px solid #D1D5DB; border-radius: 8px; padding: 0; overflow: hidden; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); transition: border-color 0.2s ease;" onmouseover="this.style.borderColor=\'#9CA3AF\';" onmouseout="this.style.borderColor=\'#D1D5DB\';">';
            html += '<div style="padding: 12px; display: flex; align-items: center;">';
            html += '<svg style="width: 18px; height: 18px; color: #6A7282;" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">';
            html += '<path d="M17.5 17.5L12.5001 12.5M14.1667 8.33333C14.1667 11.555 11.555 14.1667 8.33333 14.1667C5.11167 14.1667 2.5 11.555 2.5 8.33333C2.5 5.11167 5.11167 2.5 8.33333 2.5C11.555 2.5 14.1667 5.11167 14.1667 8.33333Z" stroke="currentColor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>';
            html += '</svg>';
            html += '</div>';
            html += '<input type="text" id="ajaxSearchInput" placeholder="Search articles..." style="border: none; outline: none; padding: 12px 0; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; color: #030712; background: transparent; flex: 1;" value="' + query + '">';
            html += '<button type="submit" id="ajaxSearchBtn" style="background: #2563EB; color: #fff; border: none; padding: 12px 16px; cursor: pointer; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 500; transition: background-color 0.2s ease; display: flex; align-items: center; gap: 6px;" onmouseover="this.style.backgroundColor=\'#1D4ED8\';" onmouseout="this.style.backgroundColor=\'#2563EB\';">';
            html += '<span class="ajax-search-text">Search</span>';
            html += '<span class="ajax-search-loading" style="display: none;">';
            html += '<svg style="width: 12px; height: 12px; animation: spin 1s linear infinite;" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">';
            html += '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" opacity="0.3"></circle>';
            html += '<path d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" fill="currentColor"></path>';
            html += '</svg>';
            html += '</span>';
            html += '</button>';
            html += '</div>';
            html += '</form>';
            html += '</div>';
            html += '</div>';

            // Third row: Left-aligned search results title
            html += '<div style="margin-bottom: 24px;">';
            html += '<h1 style="color: #030712; font-size: 28px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 600; line-height: 36px; margin: 0; text-align: left;">';
            html += 'Search results for "' + query + '"';
            html += '</h1>';
            html += '</div>';

            html += '<style>';
            html += '@media (max-width: 768px) {';
            html += '.header-buttons-mobile { flex-direction: column !important; width: 100% !important; gap: 8px !important; }';
            html += '.header-buttons-mobile a { width: 100% !important; justify-content: center !important; }';
            html += '}';
            html += '</style>';
            html += '</div>';

            if (results.length > 0) {
                html += '<div class="help-cards-grid-responsive" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">';
                results.forEach(function(article) {
                    html += '<div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 8px; padding: 20px; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); transition: box-shadow 0.2s ease, border-color 0.2s ease;" onmouseover="this.style.boxShadow=\'0px 4px 6px rgba(44, 54, 53, 0.08)\'; this.style.borderColor=\'#D1D5DB\';" onmouseout="this.style.boxShadow=\'0px 1px 1.5px rgba(44, 54, 53, 0.03)\'; this.style.borderColor=\'#E5E7EB\';">';
                    html += '<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">';
                    html += '<h3 style="color: #030712; font-size: 18px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 600; line-height: 24px; margin: 0;">' + (article.title || 'Untitled Article') + '</h3>';
                    html += '</div>';

                    if (article.body) {
                        html += '<div style="margin-bottom: 16px;">';
                        html += '<p style="color: #6A7282; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; line-height: 20px; margin: 0; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">';
                        html += article.body.replace(/<[^>]*>/g, '').substring(0, 200) + '...';
                        html += '</p>';
                        html += '</div>';
                    }

                    html += '<a href="' + '{{ route("help-center.show", ":id") }}'.replace(':id', article.id) + '" style="display: inline-flex; align-items: center; color: #2563EB; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 500; line-height: 20px; text-decoration: none; transition: color 0.2s ease;" onmouseover="this.style.color=\'#1D4ED8\';" onmouseout="this.style.color=\'#2563EB\';">';
                    html += '<span>Read more</span>';
                    html += '<svg style="width: 16px; height: 16px; flex-shrink: 0; transition: transform 0.2s ease; margin-left: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" onmouseover="this.style.transform=\'translateX(4px)\';" onmouseout="this.style.transform=\'translateX(0)\';">';
                    html += '<path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>';
                    html += '</svg>';
                    html += '</a>';
                    html += '</div>';
                });
                html += '</div>';
            } else {
                html += '<div style="text-align: center; padding: 60px 20px;">';
                html += '<div style="margin-bottom: 24px;">';
                html += '<svg style="width: 64px; height: 64px; color: #D1D5DB;" width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">';
                html += '<path d="M21 21L16.5 16.5M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>';
                html += '</svg>';
                html += '</div>';
                html += '<h3 style="color: #030712; font-size: 24px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 600; line-height: 32px; margin-bottom: 8px;">No results found</h3>';
                html += '<p style="color: #6A7282; font-size: 16px; font-family: \'Geist\', \'Inter\', sans-serif; margin-bottom: 24px;">We couldn\'t find any articles matching "' + query + '". Try different keywords or check the spelling.</p>';
                html += '<div style="display: flex; gap: 12px; justify-content: center;">';
                html += '<button onclick="showAllArticles()" style="display: inline-flex; align-items: center; padding: 12px 24px; background: #2563EB; color: #fff; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 500; border: none; border-radius: 6px; transition: background-color 0.2s ease; cursor: pointer;" onmouseover="this.style.backgroundColor=\'#1D4ED8\';" onmouseout="this.style.backgroundColor=\'#2563EB\';">Browse All Articles</button>';
                html += '<a href="' + '{{ route("help-center.ticket.create") }}' + '" style="display: inline-flex; align-items: center; padding: 12px 24px; background: #fff; color: #030712; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; font-weight: 500; border: 1px solid #D1D5DB; border-radius: 6px; transition: all 0.2s ease; text-decoration: none;" onmouseover="this.style.backgroundColor=\'#F3F4F6\'; this.style.borderColor=\'#9CA3AF\';" onmouseout="this.style.backgroundColor=\'#fff\'; this.style.borderColor=\'#D1D5DB\';">Contact Support</a>';
                html += '</div>';
                html += '</div>';
            }

            // Replace the content after the header
            const currentContent = contentContainer.html();
            const headerContent = currentContent.split('<div style="margin-bottom: 32px;">')[0];
            contentContainer.html(headerContent + html);

            // Attach event handlers to the dynamically created search form
            setTimeout(function() {
                handleAjaxSearch();
            }, 100);
        }

        // Function to show all articles
        window.showAllArticles = function() {
            contentContainer.html(originalContent);
            searchInput.val('');
        };

        // Function to handle AJAX search form (dynamically created)
        window.handleAjaxSearch = function() {
            const ajaxSearchForm = $('#ajaxSearchForm');
            const ajaxSearchInput = $('#ajaxSearchInput');
            const ajaxSearchBtn = $('#ajaxSearchBtn');

            if (ajaxSearchForm.length > 0) {
                // Handle Enter key in AJAX search input
                ajaxSearchInput.off('keypress').on('keypress', function(e) {
                    if (e.which === 13) { // Enter key
                        e.preventDefault();
                        const query = $(this).val().trim();
                        if (query.length > 0) {
                            performSearch(query, ajaxSearchBtn);
                        }
                    }
                });

                // Handle AJAX search form submission
                ajaxSearchForm.off('submit').on('submit', function(e) {
                    e.preventDefault();
                    const query = ajaxSearchInput.val().trim();
                    if (query.length > 0) {
                        performSearch(query, ajaxSearchBtn);
                    }
                });
            }
        };

        // Handle Enter key in search input
        searchInput.on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                const query = $(this).val().trim();
                performSearch(query, searchBtn);
            }
        });

        // Handle form submission
        searchForm.on('submit', function(e) {
            e.preventDefault();
            const query = searchInput.val().trim();
            performSearch(query, searchBtn);
        });

        // Handle search input changes (optional - for real-time search)
        let searchTimeout;
        searchInput.on('input', function() {
            const query = $(this).val().trim();
            clearTimeout(searchTimeout);
            if (query.length > 2) { // Only search if more than 2 characters
                searchTimeout = setTimeout(function() {
                    performSearch(query, searchBtn);
                }, 500); // Debounce for 500ms
            } else if (query.length === 0) {
                // Show original content if input is cleared
                contentContainer.html(originalContent);
            }
        });
        var $form = $('#createTicketForm');
        var $submitBtn = $('#submitTicketBtn');
        var $cancelBtn = $('#cancelTicketBtn');
        var $modal = $('#createTicketModal');
        var $modalMessages = $('#ticketModalMessages');
        var $pageMessages = $('.help-center-container-responsive').first();
        
        // Function to show success message at top of page
        function showPageSuccess(message) {
            var successHtml = '<div id="ticketSuccessMessage" style="background: #D1FAE5; border: 1px solid #10B981; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; color: #065F46; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif; animation: slideDown 0.3s ease;">' +
                $('<div>').text(message).html() +
                '</div>';
            
            // Remove existing success message if any
            $('#ticketSuccessMessage').remove();
            
            // Insert at the top of the content area
            $pageMessages.prepend(successHtml);
            
            // Auto-hide after 5 seconds
            setTimeout(function() {
                $('#ticketSuccessMessage').fadeOut(300, function() {
                    $(this).remove();
                });
            }, 5000);
        }
        
        // Function to show error in modal
        function showModalError(message, errors) {
            var errorHtml = '<div style="background: #FEE2E2; border: 1px solid #EF4444; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; color: #991B1B; font-size: 14px; font-family: \'Geist\', \'Inter\', sans-serif;">';
            
            if (errors && typeof errors === 'object') {
                errorHtml += '<ul style="margin: 0; padding-left: 20px;">';
                $.each(errors, function(field, messages) {
                    $.each(messages, function(index, msg) {
                        errorHtml += '<li>' + $('<div>').text(msg).html() + '</li>';
                    });
                });
                errorHtml += '</ul>';
            } else {
                errorHtml += $('<div>').text(message).html();
            }
            errorHtml += '</div>';
            
            $modalMessages.html(errorHtml);
        }
        
        // Handle form submission via AJAX
        $form.on('submit', function(e) {
            e.preventDefault();
            
            // Clear previous messages
            $modalMessages.html('');
            
            // Disable submit button and show loading state
            $submitBtn.prop('disabled', true);
            $submitBtn.find('.submit-text').hide();
            $submitBtn.find('.submit-loading').show();
            $cancelBtn.prop('disabled', true);
            
            // Get form data
            var formData = $form.serialize();
            
            // Submit via AJAX
            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        // Show success message at top of page
                        showPageSuccess(response.message);
                        
                        // Close modal
                        $modal.modal('hide');
                        
                        // Reset form
                        $form[0].reset();
                        $('#ticket_name').val('{{ auth()->user()->name ?? '' }}');
                        $('#ticket_email').val('{{ auth()->user()->email ?? '' }}');
                    }
                },
                error: function(xhr) {
                    var errorMessage = 'An error occurred. Please try again.';
                    var errors = null;
                    
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        if (xhr.responseJSON.errors) {
                            errors = xhr.responseJSON.errors;
                        }
                    }
                    
                    // Show error in modal
                    showModalError(errorMessage, errors);
                },
                complete: function() {
                    // Re-enable submit button and hide loading state
                    $submitBtn.prop('disabled', false);
                    $submitBtn.find('.submit-text').show();
                    $submitBtn.find('.submit-loading').hide();
                    $cancelBtn.prop('disabled', false);
                }
            });
        });
        
        // Handle initial page load with session messages (for non-AJAX fallback)
        @if(session('success'))
            showPageSuccess({!! json_encode(session('success')) !!});
            $modal.modal('hide');
            $form[0].reset();
            $('#ticket_name').val('{{ auth()->user()->name ?? '' }}');
            $('#ticket_email').val('{{ auth()->user()->email ?? '' }}');
        @endif

        @if(session('error'))
            $modal.modal('show');
            showModalError({!! json_encode(session('error')) !!});
        @endif

        @if($errors->any())
            $modal.modal('show');
            var validationErrors = {};
            @foreach($errors->all() as $key => $error)
                validationErrors['{{ $key }}'] = [{!! json_encode($error) !!}];
            @endforeach
            showModalError('Please fix the errors below', validationErrors);
        @endif

        // Reset modal when closed
        $modal.on('hidden.bs.modal', function () {
            $modalMessages.html('');
            $form[0].reset();
            $('#ticket_name').val('{{ auth()->user()->name ?? '' }}');
            $('#ticket_email').val('{{ auth()->user()->email ?? '' }}');
            $submitBtn.prop('disabled', false);
            $submitBtn.find('.submit-text').show();
            $submitBtn.find('.submit-loading').hide();
            $cancelBtn.prop('disabled', false);
        });
    });
</script>
<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }
</style>
@endpush

@endsection
