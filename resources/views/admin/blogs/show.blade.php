<x-app-layout>
    <article class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Back Button -->
            <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to all blogs
            </a>

            <!-- Blog Header -->
            <header class="mb-8">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    {{ $blog->title }}
                </h1>
                
                <div class="flex items-center text-gray-600">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="font-medium">{{ $blog->user->name }}</span>
                    </div>
                    <span class="mx-3">•</span>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <time datetime="{{ $blog->created_at->toISOString() }}">
                            {{ $blog->created_at->format('F d, Y') }}
                        </time>
                    </div>
                </div>
            </header>

            <!-- Featured Image -->
            @if($blog->image)
                <div class="mb-8 rounded-lg overflow-hidden shadow-xl">
                    <img src="{{ asset('storage/' . $blog->image) }}" 
                         alt="{{ $blog->title }}" 
                         class="w-full h-auto">
                </div>
            @endif

            <!-- Blog Content -->
            <div class="prose prose-lg max-w-none bg-white rounded-lg shadow-md p-8">
                <div class="text-gray-800 leading-relaxed whitespace-pre-line">
                    {{ $blog->content }}
                </div>
            </div>


</x-app-layout>