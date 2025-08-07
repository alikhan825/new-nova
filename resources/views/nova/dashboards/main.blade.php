@extends('nova::layout')

@section('content')
<div class="mx-auto py-6 max-w-7xl">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Listings Dashboard</h3>
        </div>
        
        <div class="p-6">
            @if($listings->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($listings as $listing)
                        <div class="bg-white rounded-lg shadow-md p-4 cursor-pointer hover:shadow-lg transition-shadow border border-gray-200">
                            <div class="flex items-start space-x-4">
                                <div class="w-16 h-16 bg-contain bg-no-repeat bg-center rounded" 
                                     style="background-image: url('{{ $listing->logo_url }}')">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-2">
                                        @if($listing->is_featured)
                                            <span class="text-xs text-green-600 flex items-center">
                                                <svg class="fill-current text-gray-500 w-3 h-3 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                    <path d="M13,8 L13,0 L3,12 L7,12 L7,20 L17,8 L13,8 Z"></path>
                                                </svg>
                                                Featured
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $listing->name }}</h3>
                                    
                                    <div class="text-sm text-gray-600 space-y-1">
                                        @if($listing->hours)
                                            <p><span class="font-semibold">Hours:</span> {{ $listing->hours }}</p>
                                        @endif
                                        <p><span class="font-semibold">Address:</span> {{ $listing->address }}, {{ $listing->city }}, {{ $listing->state }} {{ $listing->zip }}</p>
                                        <p><span class="font-semibold">Phone:</span> {{ $listing->phone }}</p>
                                        @if($listing->distance)
                                            <span class="inline-block bg-green-500 rounded px-2 py-1 text-xs font-semibold text-white">{{ $listing->distance }} mi.</span>
                                        @endif
                                    </div>
                                    
                                    <div class="flex space-x-2 mt-3">
                                        @if($listing->web_url)
                                            <a href="{{ $listing->web_url }}" target="_blank" class="text-blue-600 hover:underline text-xs">
                                                <i class="fas fa-desktop"></i> Website
                                            </a>
                                        @endif
                                        @if($listing->linkedin_url)
                                            <a href="{{ $listing->linkedin_url }}" target="_blank" class="text-blue-600 hover:underline text-xs">
                                                <i class="fab fa-linkedin"></i> LinkedIn
                                            </a>
                                        @endif
                                        @if($listing->youtube_url)
                                            <a href="{{ $listing->youtube_url }}" target="_blank" class="text-blue-600 hover:underline text-xs">
                                                <i class="fab fa-youtube text-red-500"></i> YouTube
                                            </a>
                                        @endif
                                        @if($listing->instagram_url)
                                            <a href="{{ $listing->instagram_url }}" target="_blank" class="text-blue-600 hover:underline text-xs">
                                                <i class="fab fa-instagram text-pink-500"></i> Instagram
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500">No listings available</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 