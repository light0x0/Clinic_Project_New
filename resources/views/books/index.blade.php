@extends('layouts.main')

@push('styles')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush

@section('middle')
<div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Read a Book</h1>
            <p class="text-gray-600">Discover medical and healthcare books from Open Library</p>
            
            <!-- Search Bar -->
            <div class="mt-6 max-w-2xl">
                <form action="{{ route('books.index') }}" method="GET" class="flex gap-4">
                    <div class="flex-1">
                        <input type="text" 
                               name="q" 
                               value="{{ $query }}" 
                               placeholder="Search for medical books, authors, or topics..."
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                        Search
                    </button>
                </form>
            </div>

            @if($books && isset($books['numFound']))
                <div class="mt-4 text-sm text-gray-600">
                    Found {{ number_format($books['numFound']) }} books
                    @if($query !== 'medical')
                        for "{{ $query }}"
                    @endif
                </div>
            @endif
        </div>

        <!-- Books Grid -->
        @if($books && isset($books['docs']) && count($books['docs']) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($books['docs'] as $book)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="relative">
                            @if(isset($book['cover_url']))
                                <img src="{{ $book['cover_url'] }}"
                                     alt="{{ $book['title'] ?? 'Book Cover' }}"
                                     class="w-full h-48 object-cover"
                                     onerror="this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&h=300&fit=crop'">
                            @elseif(isset($book['cover_i']))
                                <img src="https://covers.openlibrary.org/b/id/{{ $book['cover_i'] }}-L.jpg"
                                     alt="{{ $book['title'] ?? 'Book Cover' }}"
                                     class="w-full h-48 object-cover"
                                     onerror="this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&h=300&fit=crop'">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            @endif
                            
                            @if(isset($book['ebook_access']) && $book['ebook_access'] === 'public')
                                <div class="absolute top-4 right-4 bg-green-600 text-white px-2 py-1 rounded-full text-xs font-semibold">
                                    FREE
                                </div>
                            @elseif(isset($book['ia']) && count($book['ia']) > 0)
                                <div class="absolute top-4 right-4 bg-blue-600 text-white px-2 py-1 rounded-full text-xs font-semibold">
                                    PDF
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">
                                {{ $book['title'] ?? 'Unknown Title' }}
                            </h3>
                            
                            @if(isset($book['author_name']) && count($book['author_name']) > 0)
                                <p class="text-sm text-gray-600 mb-2">
                                    by {{ implode(', ', array_slice($book['author_name'], 0, 2)) }}
                                    @if(count($book['author_name']) > 2)
                                        and {{ count($book['author_name']) - 2 }} more
                                    @endif
                                </p>
                            @endif

                            @if(isset($book['subject']) && count($book['subject']) > 0)
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                    Topics: {{ implode(', ', array_slice($book['subject'], 0, 3)) }}
                                    @if(count($book['subject']) > 3)...@endif
                                </p>
                            @endif

                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500">
                                    @if(isset($book['first_publish_year']))
                                        {{ $book['first_publish_year'] }}
                                    @endif
                                    @if(isset($book['number_of_pages_median']))
                                        • {{ $book['number_of_pages_median'] }} pages
                                    @endif
                                </div>
                                
                                @if(isset($book['ia']) && count($book['ia']) > 0)
                                    <a href="https://archive.org/details/{{ $book['ia'][0] }}" 
                                       target="_blank"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                        Read Online
                                    </a>
                                @else
                                    <a href="https://openlibrary.org{{ $book['key'] }}" 
                                       target="_blank"
                                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                        View Details
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No books found</h3>
                <p class="text-gray-500 mb-4">Try searching for different medical topics or authors.</p>
                <a href="{{ route('books.index', ['q' => 'medical']) }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Browse Medical Books
                </a>
            </div>
        @endif

        <!-- Pagination -->
        @if($books && isset($books['numFound']) && $books['numFound'] > 24)
            <div class="mt-12 flex justify-center">
                <div class="flex items-center space-x-2">
                    @if($page > 1)
                        <a href="{{ route('books.index', ['q' => $query, 'page' => $page - 1]) }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                            Previous
                        </a>
                    @endif

                    <span class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                        Page {{ $page }}
                    </span>

                    @if($books['numFound'] > ($page * 24))
                        <a href="{{ route('books.index', ['q' => $query, 'page' => $page + 1]) }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                            Next
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- Categories Section -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse by Category</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($categories as $category)
                    <a href="{{ route('books.index', ['q' => $category['query']]) }}" 
                       class="bg-white p-6 rounded-lg shadow hover:shadow-md transition-shadow cursor-pointer group">
                        <div class="text-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200 transition-colors">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $category['icon'] }}"></path>
                                </svg>
                            </div>
                            <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                {{ $category['name'] }}
                            </h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $category['count'] }} books</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Popular Searches -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Popular Medical Topics</h2>
            <div class="flex flex-wrap gap-3">
                @php
                    $suggestions = ['anatomy', 'cardiology', 'surgery', 'nursing', 'pharmacology', 'pediatrics', 'psychiatry', 'radiology', 'emergency medicine', 'pathology'];
                @endphp
                @foreach($suggestions as $suggestion)
                    <a href="{{ route('books.index', ['q' => $suggestion]) }}" 
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors text-sm">
                        {{ ucfirst($suggestion) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
