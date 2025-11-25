<x-layout>
    <div class="max-w-3xl px-4 pt-6 lg:pt-10 pb-12 sm:px-6 lg:px-8 mx-auto">
        <div class="max-w-2xl">
            <!-- Content -->
            <div class="space-y-5 md:space-y-8">
                <div class="space-y-3">
                    <h2 class="text-2xl font-bold md:text-3xl dark:text-white">{{ $post->title }}</h2>

                    <div class="flex items-center gap-x-5">
                        <p class="text-xs sm:text-sm text-gray-800 dark:text-gray-200">
                            {{ $post->published_at ? $post->published_at->format('F d, Y') : 'Draft' }}
                        </p>
                        <span class="text-xs sm:text-sm text-gray-800 dark:text-gray-200">|</span>
                        <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200">
                            {{ $post->category->name }}
                        </span>
                    </div>
                </div>

                <figure>
                    <img class="w-full object-cover rounded-xl" src="{{ $post->image ?? 'https://images.unsplash.com/photo-1633114128174-2f8aa49759b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80' }}" alt="Image Description">
                </figure>

                <div class="text-lg text-gray-800 dark:text-gray-200">
                    {!! nl2br(e($post->content)) !!}
                </div>
                
                <div class="mt-8">
                    <a class="inline-flex justify-center items-center gap-x-3 text-center bg-blue-600 hover:bg-blue-700 border border-transparent text-sm lg:text-base text-white font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 focus:ring-offset-white transition py-3 px-4 dark:focus:ring-offset-gray-800" href="{{ route('blog.index') }}">
                        Back to Blog
                    </a>
                </div>
            </div>
            <!-- End Content -->
        </div>
    </div>
</x-layout>
