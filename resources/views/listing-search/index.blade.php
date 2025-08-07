@extends('nova::layout')

@section('content')
<div class="mx-auto py-8 max-w-7xl">
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                Listing Search
            </h1>
            
            <div class="mb-6">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Search Listings
                </label>
                <div class="mt-1">
                    <input type="text" 
                           name="search" 
                           id="search" 
                           class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                           placeholder="Enter location, specialty, or keyword...">
                </div>
            </div>

            <div class="mb-6">
                <label for="specialty" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Specialty
                </label>
                <select name="specialty" 
                        id="specialty" 
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">All Specialties</option>
                    <option value="cardiology">Cardiology</option>
                    <option value="dermatology">Dermatology</option>
                    <option value="neurology">Neurology</option>
                    <option value="orthopedics">Orthopedics</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="lien_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Lien Type
                </label>
                <select name="lien_type" 
                        id="lien_type" 
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">All Lien Types</option>
                    <option value="medical">Medical</option>
                    <option value="legal">Legal</option>
                    <option value="insurance">Insurance</option>
                </select>
            </div>

            <div class="flex justify-end">
                <button type="button" 
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search Listings
                </button>
            </div>

            <div class="mt-8">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                    Search Results
                </h2>
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                    <p class="text-gray-500 dark:text-gray-400 text-center">
                        Enter search criteria above to find listings
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
