@include('layouts.web.header')

<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="!text-5xl lg:!text-3xl !font-bold text-gray-900 mb-2 leading-tight">Tender Notices</h1>
            <p class="text-gray-600 !text-2xl lg:!text-base leading-snug">Procurement opportunities from IPAO NGO</p>
        </div>

        <!-- Filters -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div class="flex flex-wrap gap-2">
                @foreach (['open' => 'Open', 'closed' => 'Closed', 'all' => 'All'] as $key => $label)
                    <a href="{{ route('tenders', array_filter(['status' => $key, 'q' => request('q')])) }}"
                       class="px-4 py-2 rounded-full !text-xl lg:!text-sm font-medium border transition-colors {{ $filter === $key ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:bg-blue-50' }}">
                        {{ $label }} ({{ $counts[$key] }})
                    </a>
                @endforeach
            </div>
            <form action="{{ route('tenders') }}" method="get" class="flex gap-2">
                <input type="hidden" name="status" value="{{ $filter }}">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search title, tender no..."
                       class="w-full md:w-72 px-4 py-2 border border-gray-300 rounded-lg !text-xl lg:!text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg !text-xl lg:!text-sm hover:bg-blue-700">Search</button>
            </form>
        </div>

        <!-- Tender list -->
        <div class="space-y-4">
            @forelse ($tenders as $tender)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                @if ($tender->is_open)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full !text-lg lg:!text-xs font-semibold">Open</span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full !text-lg lg:!text-xs font-semibold">Closed</span>
                                @endif
                                @if ($tender->category)
                                    <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full !text-lg lg:!text-xs font-medium">{{ $tender->category }}</span>
                                @endif
                                @if ($tender->tender_no)
                                    <span class="!text-lg lg:!text-xs text-gray-500">Ref: {{ $tender->tender_no }}</span>
                                @endif
                            </div>
                            <a href="{{ route('tenders.show', $tender->id) }}">
                                <h2 class="!text-3xl lg:!text-xl !font-bold text-gray-900 hover:text-blue-700 leading-tight mb-2">{{ $tender->title }}</h2>
                            </a>
                            <div class="flex flex-wrap gap-x-6 gap-y-1 !text-lg lg:!text-sm text-gray-600">
                                @if ($tender->publish_date)
                                    <span><span class="font-medium">Published:</span> {{ $tender->publish_date->format('d M Y') }}</span>
                                @endif
                                @if ($tender->submission_deadline)
                                    <span class="{{ $tender->is_open ? 'text-red-600' : '' }}"><span class="font-medium">Deadline:</span> {{ $tender->submission_deadline->format('d M Y, h:i A') }}</span>
                                @endif
                                @if ($tender->location)
                                    <span><span class="font-medium">Location:</span> {{ $tender->location }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex md:flex-col gap-2 shrink-0">
                            <a href="{{ route('tenders.show', $tender->id) }}"
                               class="inline-flex justify-center items-center px-5 py-2 bg-blue-600 text-white rounded-lg !text-xl lg:!text-sm font-medium hover:bg-blue-700">
                                View Details
                            </a>
                            @if ($tender->document)
                                <a href="{{ $tender->document_url }}" target="_blank"
                                   class="inline-flex justify-center items-center px-5 py-2 border border-blue-600 text-blue-700 rounded-lg !text-xl lg:!text-sm font-medium hover:bg-blue-50">
                                    Download
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-10 text-center">
                    <h2 class="!text-3xl lg:!text-xl !font-bold text-gray-900 mb-2">No tenders found</h2>
                    <p class="text-gray-600 !text-xl lg:!text-base">
                        @if ($filter === 'open')
                            There are no open tenders right now. Please check back later.
                        @else
                            Try a different filter or search term.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $tenders->links() }}
        </div>
    </div>
</section>

@include('layouts.web.footer')
