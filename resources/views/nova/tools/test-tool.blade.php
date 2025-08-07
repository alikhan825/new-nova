@extends('nova::layout')

@section('content')
<div class="mx-auto py-8 max-w-7xl">
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                Test Tool
            </h1>
            
            <div class="bg-green-50 dark:bg-green-900 rounded-lg p-6">
                <p class="text-green-800 dark:text-green-200 text-center">
                    This is a test Nova tool. If you can see this, Nova tools are working!
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
