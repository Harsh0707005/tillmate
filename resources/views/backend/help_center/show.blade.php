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
            <div style="justify-content: center; display: flex; flex-direction: column; color: #030712; font-size: 12px; font-family: Geist, sans-serif; font-weight: 500; line-height: 18px; word-wrap: break-word">{{ mb_strlen($article['title']) > 30 ? mb_substr($article['title'], 0, 30) . '...' : $article['title'] }}</div>
        </div>
    </div>
</div>

<div class="help-center-container-responsive" style="padding: 24px 20px; background: #fff; min-height: calc(100vh - 200px); max-width: 900px; margin: 0 auto;">
    <a href="{{ route('help-center.index') }}" style="display: inline-flex; align-items: center; color: #2563EB; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 500; text-decoration: none; margin-bottom: 24px;" onmouseover="this.style.color='#1D4ED8';" onmouseout="this.style.color='#2563EB';">
        <svg style="width: 16px; height: 16px; margin-right: 8px; transform: rotate(180deg);" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Back to Help Center
    </a>

    <h1 style="color: #030712; font-size: 32px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 40px; margin-bottom: 24px;">{{ $article['title'] }}</h1>

    <div style="color: #030712; font-size: 16px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 400; line-height: 24px; word-wrap: break-word;">
        <div style="max-width: 100%; overflow-x: auto;">
            {!! $article['body'] !!}
        </div>
    </div>

    @if(isset($article['updated_at']))
        <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid #EFEFEF; color: #6A7282; font-size: 14px; font-family: 'Geist', 'Inter', sans-serif;">
            Last updated: {{ \Carbon\Carbon::parse($article['updated_at'])->format('F d, Y') }}
        </div>
    @endif
</div>

@endsection
