@include('layouts.web.header')

@php
    $sidebarCareer = $careers->firstWhere('image', '!=', null);
    $sidebarImage = $sidebarCareer ? asset('uploads/careers/' . $sidebarCareer->image) : asset('img/circular.png');
    $sections = [
        'responsibilities' => ['Key Responsibilities', 'bg-blue-500'],
        'qualifications' => ['Required Qualifications', 'bg-green-500'],
        'offers' => ['What We Offer', 'bg-purple-500'],
    ];
@endphp

<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="col-span-2">
                @forelse ($careers as $career)
                    @php
                        $subject = $career->apply_subject ?: 'Application for ' . $career->title;
                    @endphp
                    <!-- Job Posting Card -->
                    <div id="career-{{ $career->id }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                        <!-- Job Header -->
                        <div class="border-b border-gray-200 pb-4 mb-6">
                            <div class="flex items-start justify-between mb-4 gap-4">
                                <div>
                                    <h2 class="!text-4xl lg:!text-2xl !font-bold text-gray-900 mb-1 leading-tight">{{ $career->title }}</h2>
                                    @if ($career->organization)
                                        <p class="!text-2xl lg:!text-lg text-blue-600 !font-medium leading-snug">{{ $career->organization }}</p>
                                    @endif
                                </div>
                                @if ($career->job_type)
                                    <div class="text-right shrink-0">
                                        <div class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full !text-lg lg:!text-sm font-medium">
                                            {{ $career->job_type }}
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Job Details -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 !text-lg lg:!text-sm">
                                @if ($career->location)
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-5 h-5 lg:w-4 lg:h-4 mr-2 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span>{{ $career->location }}</span>
                                    </div>
                                @endif
                                @if ($career->job_type)
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-5 h-5 lg:w-4 lg:h-4 mr-2 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span>{{ $career->job_type }}</span>
                                    </div>
                                @endif
                                @if ($career->salary)
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-5 h-5 lg:w-4 lg:h-4 mr-2 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"></path>
                                        </svg>
                                        <span>{{ $career->salary }}</span>
                                    </div>
                                @endif
                            </div>

                            @if ($career->age_requirement || $career->deadline)
                                <div class="mt-3 !text-lg lg:!text-sm text-gray-600 flex flex-wrap gap-x-6 gap-y-1">
                                    @if ($career->age_requirement)
                                        <span><span class="font-medium">Age Requirement:</span> {{ $career->age_requirement }}</span>
                                    @endif
                                    @if ($career->deadline)
                                        <span><span class="font-medium">Deadline:</span> {{ $career->deadline->format('d M Y') }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- About the Role -->
                        @if ($career->about)
                            <div class="mb-6">
                                <h3 class="!text-3xl lg:!text-lg !font-semibold text-gray-900 mb-3 leading-tight">About the Role</h3>
                                <div class="!text-2xl lg:!text-base text-gray-700 leading-relaxed space-y-3">
                                    {!! $career->about !!}
                                </div>
                            </div>
                        @endif

                        @foreach ($sections as $field => [$heading, $dot])
                            @php $items = $career->listOf($field); @endphp
                            @if (count($items))
                                <div class="mb-6">
                                    <h3 class="!text-3xl lg:!text-lg !font-semibold text-gray-900 mb-3 leading-tight">{{ $heading }}</h3>
                                    <ul class="space-y-3 !text-xl lg:!text-base text-gray-700 leading-snug">
                                        @foreach ($items as $item)
                                            <li class="flex items-start gap-2">
                                                <span class="inline-block w-2 h-2 lg:w-1.5 lg:h-1.5 {{ $dot }} rounded-full mt-2 lg:mt-1.5 shrink-0"></span>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endforeach

                        <!-- Application Section -->
                        @if ($career->apply_email)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                                <h3 class="!text-3xl lg:!text-lg !font-semibold text-blue-900 mb-3 leading-tight">📩 To Apply:</h3>
                                <div class="!text-xl lg:!text-base text-blue-800">
                                    <p class="mb-2">
                                        Send your CV and a short cover letter to: <strong>{{ $career->apply_email }}</strong>
                                    </p>
                                    <p class="mb-4">
                                        Subject Line: <strong>{{ $subject }}</strong>
                                    </p>
                                </div>
                                <div class="mt-4">
                                    <a href="mailto:{{ $career->apply_email }}?subject={{ rawurlencode($subject) }}"
                                       class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors !text-xl lg:!text-base">
                                        <svg class="w-5 h-5 lg:w-4 lg:h-4 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                        </svg>
                                        Apply Now
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-10 mb-8 text-center">
                        <h2 class="!text-3xl lg:!text-xl !font-bold text-gray-900 mb-2">No open positions right now</h2>
                        <p class="text-gray-600 !text-xl lg:!text-base">Please check back later for new opportunities at IPAO.</p>
                    </div>
                @endforelse
            </div>

            <div class="lg:col-span-1">
                <!-- Header -->
                <div class="text-center mb-6 lg:mb-8">
                    <h1 class="!text-5xl lg:!text-3xl !font-bold text-gray-900 mb-2 leading-tight">Careers at IPAO</h1>
                    <p class="text-gray-600 !text-2xl lg:!text-base leading-snug">Join our mission to create lasting change</p>
                </div>

                <div class="sticky top-8">
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                        <div class="relative">
                            <img src="{{ $sidebarImage }}"
                                 alt="Careers at IPAO"
                                 class="w-full max-h-[600px] object-contain">
                        </div>

                        <!-- Open positions -->
                        @if ($careers->count() > 1)
                            <div class="p-4 border-b border-gray-200">
                                <h4 class="!font-semibold text-gray-900 mb-2 !text-2xl lg:!text-base">Open Positions</h4>
                                <ul class="!text-xl lg:!text-sm space-y-1">
                                    @foreach ($careers as $career)
                                        <li><a href="#career-{{ $career->id }}" class="text-blue-700 hover:underline">• {{ $career->title }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Call to Action -->
                        <div class="p-4 bg-blue-50">
                            <h4 class="!font-semibold text-blue-900 mb-2 !text-2xl lg:!text-base">Why Join IPAO?</h4>
                            <ul class="!text-xl lg:!text-sm text-blue-800 space-y-1">
                                <li>• Purpose-driven work</li>
                                <li>• Field-based opportunities</li>
                                <li>• Professional growth</li>
                                <li>• Community impact</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="text-center text-gray-500 !text-xl lg:!text-sm mt-8">
            <p>Join IPAO and be part of creating lasting change in communities across Bangladesh.</p>
        </div>
    </div>
</section>

@include('layouts.web.footer')
