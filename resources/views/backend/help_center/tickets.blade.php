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
            <a href="{{ route('help-center.index') }}" style="justify-content: center; display: flex; flex-direction: column; color: #2563EB; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word; text-decoration: none;">HELP CENTER</a>
        </div>
        <div style="width: 16px; height: 16px; position: relative; display: flex; align-items: center; justify-content: center">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 4L10 8L6 12" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div style="height: 20px; padding-left: 8px; padding-right: 8px; padding-top: 6px; padding-bottom: 6px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); overflow: hidden; border-radius: 4px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; gap: 2px; display: flex">
            <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">MY TICKETS</div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        .tickets-container-responsive {
            padding: 16px !important;
        }
        .tickets-title-responsive {
            font-size: 24px !important;
            line-height: 32px !important;
        }
    }
</style>

<div class="tickets-container-responsive" style="padding: 24px 20px; background: #fff; min-height: calc(100vh - 200px); max-width: 1200px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; flex-wrap: wrap; gap: 16px;">
        <h1 class="tickets-title-responsive" style="color: #030712; font-size: 32px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 40px; margin: 0;">My Support Tickets</h1>
        <a href="{{ route('help-center.ticket.create') }}" 
           style="display: inline-flex; align-items: center; padding: 10px 20px; background: #2563EB; color: #fff; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; border: none; border-radius: 6px; transition: background-color 0.2s ease; white-space: nowrap; text-decoration: none;"
           onmouseover="this.style.backgroundColor='#1D4ED8';"
           onmouseout="this.style.backgroundColor='#2563EB';">
            <svg style="width: 16px; height: 16px; margin-right: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Create New Ticket
        </a>
    </div>

    @if(session('success'))
        <div style="background: #D1FAE5; border: 1px solid #10B981; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; color: #065F46; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif;">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($tickets))
        <div style="text-align: center; padding: 48px 24px; background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px;">
            <svg style="width: 64px; height: 64px; margin: 0 auto 16px; color: #9CA3AF;" width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16 16H48M16 32H48M16 48H40" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <h3 style="color: #030712; font-size: 18px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; margin-bottom: 8px;">No tickets found</h3>
            <p style="color: #6A7282; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; margin-bottom: 24px;">You haven't created any support tickets yet.</p>
            <a href="{{ route('help-center.ticket.create') }}" 
               style="display: inline-flex; align-items: center; padding: 10px 20px; background: #2563EB; color: #fff; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; border: none; border-radius: 6px; text-decoration: none;"
               onmouseover="this.style.backgroundColor='#1D4ED8';"
               onmouseout="this.style.backgroundColor='#2563EB';">
                Create Your First Ticket
            </a>
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 16px;">
            @foreach($tickets as $ticket)
                <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 8px; padding: 20px; transition: all 0.2s ease;"
                     onmouseover="this.style.borderColor='#D1D5DB'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.1)';"
                     onmouseout="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px; flex-wrap: wrap;">
                                <a href="{{ route('help-center.ticket.show', $ticket['id']) }}" 
                                   style="color: #2563EB; font-size: 16px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; text-decoration: none;"
                                   onmouseover="this.style.textDecoration='underline';"
                                   onmouseout="this.style.textDecoration='none';">
                                    #{{ $ticket['id'] }} - {{ $ticket['subject'] }}
                                </a>
                                <span style="display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500;
                                    @if($ticket['status'] == 'open')
                                        background: #D1FAE5; color: #065F46;
                                    @elseif($ticket['status'] == 'pending')
                                        background: #FEF3C7; color: #92400E;
                                    @elseif($ticket['status'] == 'solved')
                                        background: #DBEAFE; color: #1E40AF;
                                    @else
                                        background: #F3F4F6; color: #374151;
                                    @endif">
                                    {{ ucfirst($ticket['status']) }}
                                </span>
                            </div>
                            @if(isset($ticket['description']) && !empty($ticket['description']))
                                <p style="color: #6A7282; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; margin: 0 0 12px 0; line-height: 1.5;">
                                    {{ Str::limit(strip_tags($ticket['description']), 150) }}
                                </p>
                            @endif
                            <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap; font-size: 12px; font-family: 'Geist', 'Inter', sans-serif; color: #6A7282;">
                                <span>Created: {{ \Carbon\Carbon::parse($ticket['created_at'])->format('M d, Y H:i') }}</span>
                                <span>Updated: {{ \Carbon\Carbon::parse($ticket['updated_at'])->format('M d, Y H:i') }}</span>
                                @if(isset($ticket['priority']))
                                    <span>Priority: <strong style="color: #030712;">{{ ucfirst($ticket['priority']) }}</strong></span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('help-center.ticket.show', $ticket['id']) }}" 
                           style="display: inline-flex; align-items: center; padding: 8px 16px; background: #F3F4F6; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; border: 1px solid #E5E7EB; border-radius: 6px; text-decoration: none; white-space: nowrap; transition: all 0.2s ease;"
                           onmouseover="this.style.backgroundColor='#E5E7EB'; this.style.borderColor='#D1D5DB';"
                           onmouseout="this.style.backgroundColor='#F3F4F6'; this.style.borderColor='#E5E7EB';">
                            View Details
                            <svg style="width: 16px; height: 16px; margin-left: 8px;" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection

