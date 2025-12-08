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
    <h1 class="help-center-title-responsive" style="color: #030712; font-size: 32px; font-family: 'Geist', 'Inter', sans-serif; font-weight: 600; line-height: 40px; margin-bottom: 32px;">Help Center</h1>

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

@endsection
