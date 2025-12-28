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
            <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">CREATE TICKET</div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        .ticket-form-container-responsive {
            padding: 16px !important;
        }
    }
</style>

<div class="ticket-form-container-responsive" style="padding: 24px 20px; background: #fff; min-height: calc(100vh - 200px); max-width: 800px; margin: 0 auto;">
    <a href="{{ route('help-center.index') }}" style="display: inline-flex; align-items: center; color: #2563EB; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; text-decoration: none; margin-bottom: 24px;" onmouseover="this.style.color='#1D4ED8';" onmouseout="this.style.color='#2563EB';">
        <svg style="width: 16px; height: 16px; margin-right: 8px; transform: rotate(180deg);" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Back to Help Center
    </a>

    <h1 style="color: #030712; font-size: 32px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 40px; margin-bottom: 8px;">Create Support Ticket</h1>
    <p style="color: #6A7282; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; margin-bottom: 32px;">Fill out the form below and our support team will get back to you as soon as possible.</p>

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

    @if($errors->any())
        <div style="background: #FEE2E2; border: 1px solid #EF4444; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px;">
            <ul style="margin: 0; padding-left: 20px; color: #991B1B; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('help-center.ticket.store') }}" method="POST" style="background: #fff; border: 1px solid #E5E7EB; border-radius: 8px; padding: 24px;">
        @csrf

        <div style="margin-bottom: 24px;">
            <label for="name" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Name <span style="color: #EF4444;">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required
                   style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; background: #fff; box-sizing: border-box; transition: border-color 0.2s ease;"
                   onfocus="this.style.borderColor='#2563EB'; this.style.outline='2px solid rgba(37, 99, 235, 0.1)';"
                   onblur="this.style.borderColor='#D1D5DB'; this.style.outline='none';">
        </div>

        <div style="margin-bottom: 24px;">
            <label for="email" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Email <span style="color: #EF4444;">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
                   style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; background: #fff; box-sizing: border-box; transition: border-color 0.2s ease;"
                   onfocus="this.style.borderColor='#2563EB'; this.style.outline='2px solid rgba(37, 99, 235, 0.1)';"
                   onblur="this.style.borderColor='#D1D5DB'; this.style.outline='none';">
        </div>

        <div style="margin-bottom: 24px;">
            <label for="subject" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Subject <span style="color: #EF4444;">*</span></label>
            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required placeholder="Brief description of your issue"
                   style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; background: #fff; box-sizing: border-box; transition: border-color 0.2s ease;"
                   onfocus="this.style.borderColor='#2563EB'; this.style.outline='2px solid rgba(37, 99, 235, 0.1)';"
                   onblur="this.style.borderColor='#D1D5DB'; this.style.outline='none';">
        </div>

        <div style="margin-bottom: 24px;">
            <label for="type" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Ticket Type</label>
            <select id="type" name="type"
                    style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; background: #fff; box-sizing: border-box; transition: border-color 0.2s ease;"
                    onfocus="this.style.borderColor='#2563EB'; this.style.outline='2px solid rgba(37, 99, 235, 0.1)';"
                    onblur="this.style.borderColor='#D1D5DB'; this.style.outline='none';">
                <option value="question" {{ old('type', 'question') == 'question' ? 'selected' : '' }}>Question</option>
                <option value="incident" {{ old('type') == 'incident' ? 'selected' : '' }}>Incident</option>
                <option value="problem" {{ old('type') == 'problem' ? 'selected' : '' }}>Problem</option>
                <option value="task" {{ old('type') == 'task' ? 'selected' : '' }}>Task</option>
            </select>
        </div>

        <div style="margin-bottom: 24px;">
            <label for="priority" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Priority</label>
            <select id="priority" name="priority"
                    style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; background: #fff; box-sizing: border-box; transition: border-color 0.2s ease;"
                    onfocus="this.style.borderColor='#2563EB'; this.style.outline='2px solid rgba(37, 99, 235, 0.1)';"
                    onblur="this.style.borderColor='#D1D5DB'; this.style.outline='none';">
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
        </div>

        <div style="margin-bottom: 24px;">
            <label for="description" style="display: block; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; margin-bottom: 8px;">Description <span style="color: #EF4444;">*</span></label>
            <textarea id="description" name="description" rows="6" required placeholder="Please provide detailed information about your issue..."
                      style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; color: #030712; background: #fff; box-sizing: border-box; resize: vertical; transition: border-color 0.2s ease;"
                      onfocus="this.style.borderColor='#2563EB'; this.style.outline='2px solid rgba(37, 99, 235, 0.1)';"
                      onblur="this.style.borderColor='#D1D5DB'; this.style.outline='none';">{{ old('description') }}</textarea>
            <p style="color: #6A7282; font-size: 12px; font-family: 'Geist', 'Inter', sans-serif; margin-top: 4px;">Minimum 10 characters required</p>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <a href="{{ route('help-center.index') }}" 
               style="padding: 10px 20px; border: 1px solid #D1D5DB; border-radius: 6px; background: #fff; color: #030712; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; text-decoration: none; transition: all 0.2s ease;"
               onmouseover="this.style.backgroundColor='#F3F4F6';"
               onmouseout="this.style.backgroundColor='#fff';">
                Cancel
            </a>
            <button type="submit" 
                    style="padding: 10px 20px; border: none; border-radius: 6px; background: #2563EB; color: #fff; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; cursor: pointer; transition: background-color 0.2s ease;"
                    onmouseover="this.style.backgroundColor='#1D4ED8';"
                    onmouseout="this.style.backgroundColor='#2563EB';">
                Submit Ticket
            </button>
        </div>
    </form>
</div>

@endsection

