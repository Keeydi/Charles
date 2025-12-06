@foreach($announcements as $announcement)
<article class="bg-white rounded-2xl shadow-lg overflow-hidden border-l-4 border-{{ $announcement->category_color }}-500 hover:shadow-xl transition-shadow duration-300">
    <div class="p-8">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                @if($announcement->priority === 'high')
                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium flex items-center">
                        @if($announcement->category === 'urgent')
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.598 0L3.268 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        @endif
                        {{ ucfirst($announcement->priority) }}
                    </span>
                @endif
                <span class="px-3 py-1 bg-{{ $announcement->category_color }}-100 text-{{ $announcement->category_color }}-800 rounded-full text-sm font-medium">
                    {{ $announcement->category_label }}
                </span>
                @if($announcement->is_featured)
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        Featured
                    </span>
                @endif
            </div>
            <time class="text-sm text-gray-500">{{ $announcement->formatted_date }}</time>
        </div>

        <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ $announcement->title }}</h3>

        <div class="text-gray-600 leading-relaxed mb-6">
            @if($announcement->excerpt)
                <p class="mb-4">{{ $announcement->excerpt }}</p>
            @endif
        </div>

        <!-- Full Content -->
        <div id="content-{{ $announcement->id }}" class="prose prose-sm max-w-none text-gray-600 mb-6 hidden-content" style="max-height: 200px; overflow: hidden;">
            {!! $announcement->content !!}
        </div>

        <!-- Read More / Read Less Button -->
        <button onclick="toggleContent({{ $announcement->id }})" class="text-primary-600 hover:text-primary-700 font-semibold text-sm mb-6">
            <span id="toggle-text-{{ $announcement->id }}">Read More →</span>
        </button>

        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center text-sm text-gray-500">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Posted by {{ $announcement->author ?: 'Parish Administrator' }}
            </div>

            @if($announcement->tags && count($announcement->tags) > 0)
            <div class="flex flex-wrap gap-2">
                @foreach($announcement->tags as $tag)
                    <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs">{{ $tag }}</span>
                @endforeach
            </div>
            @endif
        </div>

        @if($announcement->expires_at)
        <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-amber-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm text-amber-700">
                    This announcement expires on {{ $announcement->expires_at->format('F j, Y') }}
                </span>
            </div>
        </div>
        @endif
    </div>
</article>
@endforeach

<!-- Styles for Read More functionality -->
<style>
    .prose {
        color: inherit;
    }

    .prose p {
        margin-top: 1rem;
        margin-bottom: 1rem;
    }

    .prose ul, .prose ol {
        margin-top: 1rem;
        margin-bottom: 1rem;
        padding-left: 2rem;
    }

    .prose li {
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .prose strong {
        font-weight: 600;
    }

    .prose em {
        font-style: italic;
    }

    .hidden-content {
        transition: max-height 0.3s ease-out;
    }

    .hidden-content.expanded {
        max-height: none;
    }
</style>

<script>
function toggleContent(announcementId) {
    const contentDiv = document.getElementById('content-' + announcementId);
    const toggleButton = document.getElementById('toggle-text-' + announcementId);

    if (contentDiv.classList.contains('expanded')) {
        // Collapse content
        contentDiv.classList.remove('expanded');
        contentDiv.style.maxHeight = '200px';
        toggleButton.textContent = 'Read More →';
    } else {
        // Expand content
        contentDiv.classList.add('expanded');
        contentDiv.style.maxHeight = 'none';
        toggleButton.textContent = '← Read Less';
    }
}
</script>