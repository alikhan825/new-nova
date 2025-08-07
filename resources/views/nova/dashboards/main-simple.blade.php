@extends('nova::layout')

@section('content')
<div class="mx-auto py-6 max-w-7xl">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Listings Dashboard</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Total Listings: {{ $listings->count() }}</p>
    </div>
    
    @if($listings->count() > 0)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold mb-4">Recent Listings</h2>
            <div class="space-y-4">
                @foreach($listings as $listing)
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $listing->name }}</h3>
                        <p class="text-gray-600 dark:text-gray-400">{{ $listing->phone }}</p>
                        <p class="text-gray-600 dark:text-gray-400">{{ $listing->address }}, {{ $listing->city }}, {{ $listing->state }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <div class="text-gray-500 dark:text-gray-400 text-lg">No listings available</div>
        </div>
    @endif
</div>
@endsection 