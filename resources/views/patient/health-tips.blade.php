@extends('layouts.main')

@section('title', 'Health Tips - Patient Portal')

@section('middle')
<div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Health Tips</h1>
            <p class="text-gray-600">Expert advice to help you stay healthy and make informed decisions about your care</p>
        </div>

        <!-- Articles Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $article)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <!-- Article Header -->
                    <div class="p-6 @if($article['color'] == 'blue') bg-gradient-to-r from-blue-500 to-blue-600 @elseif($article['color'] == 'green') bg-gradient-to-r from-green-500 to-green-600 @elseif($article['color'] == 'red') bg-gradient-to-r from-red-500 to-red-600 @elseif($article['color'] == 'purple') bg-gradient-to-r from-purple-500 to-purple-600 @elseif($article['color'] == 'yellow') bg-gradient-to-r from-yellow-500 to-yellow-600 @elseif($article['color'] == 'indigo') bg-gradient-to-r from-indigo-500 to-indigo-600 @else bg-gradient-to-r from-gray-500 to-gray-600 @endif">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $article['icon'] }}"></path>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-white leading-tight">{{ $article['title'] }}</h2>
                        </div>
                    </div>

                    <!-- Article Content -->
                    <div class="p-6">
                        <!-- Introduction -->
                        <p class="text-gray-700 mb-6 leading-relaxed">{{ $article['introduction'] }}</p>

                        <!-- Tips List -->
                        <div class="space-y-3">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Key Tips:</h3>
                            @foreach($article['tips'] as $tip)
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center mr-3 mt-0.5 @if($article['color'] == 'blue') bg-blue-100 @elseif($article['color'] == 'green') bg-green-100 @elseif($article['color'] == 'red') bg-red-100 @elseif($article['color'] == 'purple') bg-purple-100 @elseif($article['color'] == 'yellow') bg-yellow-100 @elseif($article['color'] == 'indigo') bg-indigo-100 @else bg-gray-100 @endif">
                                        <svg class="w-3 h-3 @if($article['color'] == 'blue') text-blue-600 @elseif($article['color'] == 'green') text-green-600 @elseif($article['color'] == 'red') text-red-600 @elseif($article['color'] == 'purple') text-purple-600 @elseif($article['color'] == 'yellow') text-yellow-600 @elseif($article['color'] == 'indigo') text-indigo-600 @else text-gray-600 @endif" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-700 text-sm leading-relaxed">{{ $tip }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Article Footer -->
                    <div class="px-6 pb-6">
                        <div class="border-t border-gray-200 pt-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500">Health Education</span>
                                <div class="flex items-center @if($article['color'] == 'blue') text-blue-600 @elseif($article['color'] == 'green') text-green-600 @elseif($article['color'] == 'red') text-red-600 @elseif($article['color'] == 'purple') text-purple-600 @elseif($article['color'] == 'yellow') text-yellow-600 @elseif($article['color'] == 'indigo') text-indigo-600 @else text-gray-600 @endif">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-xs font-medium">Helpful Tips</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Additional Resources Section -->
        <div class="mt-12 bg-white rounded-xl shadow-lg p-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Need More Information?</h3>
                <p class="text-gray-600 mb-6 max-w-2xl mx-auto">
                    These tips are for general guidance only. Always consult with your healthcare provider for personalized medical advice and treatment recommendations.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('patient.appointments') }}"
                       class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Book an Appointment
                    </a>
                    <a href="{{ route('books.index') }}"
                       class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        Read Health Books
                    </a>
                </div>
            </div>
        </div>


    </div>
</div>
@endsection
