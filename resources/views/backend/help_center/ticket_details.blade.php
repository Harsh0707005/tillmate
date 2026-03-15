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
            <a href="{{ route('help-center.tickets') }}" style="justify-content: center; display: flex; flex-direction: column; color: #2563EB; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word; text-decoration: none;">MY TICKETS</a>
        </div>
        <div style="width: 16px; height: 16px; position: relative; display: flex; align-items: center; justify-content: center">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 4L10 8L6 12" stroke="#6A7282" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div style="height: 20px; padding-left: 8px; padding-right: 8px; padding-top: 6px; padding-bottom: 6px; background: white; box-shadow: 0px 1px 1.5px rgba(44, 54, 53, 0.03); overflow: hidden; border-radius: 4px; outline: 1px #E5E7EB solid; outline-offset: -1px; justify-content: flex-start; align-items: center; gap: 2px; display: flex">
            <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">TICKET #{{ $ticket['id'] }}</div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        .ticket-details-container-responsive {
            padding: 16px !important;
        }
        .ticket-details-title-responsive {
            font-size: 20px !important;
            line-height: 28px !important;
        }
    }
</style>

<div class="ticket-details-container-responsive" style="padding: 24px 20px; background: #fff; min-height: calc(100vh - 200px); max-width: 1000px; margin: 0 auto;">
    <a href="{{ route('help-center.tickets') }}" style="display: inline-flex; align-items: center; color: #2563EB; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; text-decoration: none; margin-bottom: 24px;" onmouseover="this.style.color='#1D4ED8';" onmouseout="this.style.color='#2563EB';">
        <svg style="width: 16px; height: 16px; margin-right: 8px; transform: rotate(180deg);" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Back to My Tickets
    </a>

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

    <!-- Ticket Header -->
    <div style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; padding: 20px; margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 16px;">
            <div style="flex: 1; min-width: 0;">
                <h1 class="ticket-details-title-responsive" style="color: #030712; font-size: 24px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 32px; margin: 0 0 8px 0;">{{ $ticket['subject'] }}</h1>
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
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
                    @if(isset($ticket['priority']))
                        <span style="display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; background: #F3F4F6; color: #374151;">
                            Priority: {{ ucfirst($ticket['priority']) }}
                        </span>
                    @endif
                    <span style="color: #6A7282; font-size: 12px; font-family: 'Geist', 'Inter', sans-serif;">
                        Ticket #{{ $ticket['id'] }}
                    </span>
                </div>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap; font-size: 12px; font-family: 'Geist', 'Inter', sans-serif; color: #6A7282; padding-top: 12px; border-top: 1px solid #E5E7EB;">
            <span>Created: {{ \Carbon\Carbon::parse($ticket['created_at'])->format('M d, Y H:i') }}</span>
            <span>Updated: {{ \Carbon\Carbon::parse($ticket['updated_at'])->format('M d, Y H:i') }}</span>
        </div>
    </div>

    <!-- Comments/Replies Section -->
    <div style="margin-bottom: 24px;">
        <h2 style="color: #030712; font-size: 18px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; margin-bottom: 16px;">Conversation</h2>
        
        <div style="display: flex; flex-direction: column; gap: 16px;">
            @if(empty($comments))
                <div style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; padding: 20px; text-align: center; color: #6A7282; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif;">
                    No replies yet. Be the first to reply!
                </div>
            @else
                @foreach($comments as $comment)
                    <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 8px; padding: 16px; 
                        @if(isset($comment['author_id']) && $comment['author_id'] == $ticket['requester_id'])
                            border-left: 4px solid #2563EB;
                        @else
                            border-left: 4px solid #10B981;
                        @endif">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                            <div>
                                <div style="color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; margin-bottom: 4px;">
                                    @if(isset($comment['author_id']) && $comment['author_id'] == $ticket['requester_id'])
                                        You
                                    @else
                                        Support Team
                                    @endif
                                </div>
                                <div style="color: #6A7282; font-size: 12px; font-family: 'Geist', 'Inter', sans-serif;">
                                    {{ \Carbon\Carbon::parse($comment['created_at'])->format('M d, Y H:i') }}
                                </div>
                            </div>
                            @if(isset($comment['public']) && !$comment['public'])
                                <span style="display: inline-flex; align-items: center; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; background: #FEF3C7; color: #92400E;">
                                    Internal Note
                                </span>
                            @endif
                        </div>
                        <div style="color: #374151; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; line-height: 1.6; white-space: pre-wrap;">
                            {!! nl2br(e($comment['body'])) !!}
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- Reply Form -->
    @if($ticket['status'] !== 'closed')
        <div style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; padding: 20px;">
            <h3 style="color: #030712; font-size: 16px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; margin-bottom: 16px;">Add a Reply</h3>
            
            @if($errors->any())
                <div style="background: #FEE2E2; border: 1px solid #EF4444; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px;">
                    <ul style="margin: 0; padding-left: 20px; color: #991B1B; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('help-center.ticket.reply', $ticket['id']) }}" method="POST">
                @csrf
                <div style="margin-bottom: 16px;">
                    <label for="comment" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Your Reply <span style="color: #EF4444;">*</span></label>
                    <textarea id="comment" name="comment" rows="6" required placeholder="Type your reply here..."
                              style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; background: #fff; box-sizing: border-box; resize: vertical; transition: border-color 0.2s ease;"
                              onfocus="this.style.borderColor='#2563EB'; this.style.outline='2px solid rgba(37, 99, 235, 0.1)';"
                              onblur="this.style.borderColor='#D1D5DB'; this.style.outline='none';">{{ old('comment') }}</textarea>
                    <p style="color: #6A7282; font-size: 12px; font-family: 'Geist', 'Inter', sans-serif; margin-top: 4px;">Minimum 10 characters required</p>
                </div>
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="submit" 
                            style="padding: 10px 20px; border: none; border-radius: 6px; background: #2563EB; color: #fff; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; cursor: pointer; transition: background-color 0.2s ease;"
                            onmouseover="this.style.backgroundColor='#1D4ED8';"
                            onmouseout="this.style.backgroundColor='#2563EB';">
                        Send Reply
                    </button>
                </div>
            </form>
        </div>
    @else
        <div style="background: #F3F4F6; border: 1px solid #E5E7EB; border-radius: 8px; padding: 20px; text-align: center; color: #6A7282; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif;">
            This ticket is closed. You can no longer reply to it.
        </div>
    @endif
</div>

@endsection

