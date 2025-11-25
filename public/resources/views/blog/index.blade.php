<x-layout>
    <div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">
        <!-- Title -->
        <div class="max-w-2xl mx-auto text-center mb-10 lg:mb-14">
            <h2 class="text-2xl font-bold md:text-4xl md:leading-tight dark:text-white">The Blog</h2>
            <p class="mt-1 text-gray-600 dark:text-gray-400">Latest updates and stories.</p>
        </div>
        <!-- End Title -->

        <!-- Search and Filter -->
        <div class="mb-10">
            <form action="{{ route('blog.index') }}" method="GET" class="flex flex-col sm:flex-row justify-between items-center gap-4" onsubmit="document.getElementById('category-select').disabled = true;">
                <div class="w-full sm:w-auto flex-1 max-w-md relative">
                    <label for="search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input type="search" id="search" name="search" value="{{ request('search') }}" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search articles..." />
                    <button type="submit" class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
                </div>

                <div class="w-full sm:w-auto">
                    <select id="category-select" name="category" onchange="this.form.submit()" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
        <!-- End Search and Filter -->

        <!-- Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($posts as $post)
                <a class="group flex flex-col h-full border border-gray-200 hover:border-transparent hover:shadow-lg transition-all duration-300 rounded-xl p-5 dark:border-gray-700 dark:hover:border-transparent dark:hover:shadow-black/[.4]" href="{{ route('blog.show', $post->slug) }}">
                    <div class="aspect-w-16 aspect-h-11">
                        <img class="w-full object-cover rounded-xl" src="{{ $post->image ?? 'https://images.unsplash.com/photo-1633114128174-2f8aa49759b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80' }}" alt="Image Description">
                    </div>
                    <div class="my-6">
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-300 dark:group-hover:text-white">
                            {{ $post->title }}
                        </h3>
                        <p class="mt-5 text-gray-600 dark:text-gray-400">
                            {{ Str::limit($post->excerpt, 100) }}
                        </p>
                    </div>
                    <div class="mt-auto flex items-center gap-x-3">
                        <span class="text-xs text-gray-500 dark:text-gray-500">
                            {{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-500">
                            {{ $post->category->name }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-10">
                    <p class="text-gray-500">No posts found.</p>
                </div>
            @endforelse
        </div>
        <!-- End Grid -->

        <!-- Pagination -->
        <div class="mt-12">
            {{ $posts->links() }}
        </div>
        <!-- End Pagination -->
    </div>
</x-layout>
