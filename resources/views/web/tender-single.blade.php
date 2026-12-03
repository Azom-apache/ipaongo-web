@include('layouts.web.header')

@php
    $dateRows = array_filter([
        'Publish Date' => $tender->publish_date ? $tender->publish_date->format('d M Y') : null,
        'Pre-bid Meeting' => $tender->pre_bid_meeting ? $tender->pre_bid_meeting->format('d M Y, h:i A') : null,
        'Submission Deadline' => $tender->submission_deadline ? $tender->submission_deadline->format('d M Y, h:i A') : null,
        'Opening Date' => $tender->opening_date ? $tender->opening_date->format('d M Y, h:i A') : null,
    ]);
    $infoRows = array_filter([
        'Tender No' => $tender->tender_no,
        'Category' => $tender->category,
        'Procurement Method' => $tender->procurement_method,
        'Procuring Organization' => $tender->organization,
        'Project' => $tender->project_name,
        'Location' => $tender->location,
        'Estimated Value' => $tender->estimated_value,
        'Tender Security' => $tender->tender_security,
        'Document Price' => $tender->document_price,
    ]);
    $lists = [
        'eligibility' => ['Eligibility Criteria', 'bg-green-500'],
        'required_documents' => ['Required Documents', 'bg-blue-500'],
    ];
@endphp

<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <a href="{{ route('tenders') }}" class="inline-flex items-center text-blue-700 hover:underline mb-4 !text-xl lg:!text-sm">&larr; Back to all tenders</a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="border-b border-gray-200 pb-4 mb-6">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        @if ($tender->is_open)
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full !text-lg lg:!text-sm font-semibold">Open</span>
                        @else
                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full !text-lg lg:!text-sm font-semibold">Closed</span>
                        @endif
                        @if ($tender->category)
                            <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-full !text-lg lg:!text-sm font-medium">{{ $tender->category }}</span>
                        @endif
                    </div>
                    <h1 class="!text-4xl lg:!text-2xl !font-bold text-gray-900 mb-1 leading-tight">{{ $tender->title }}</h1>
                    @if ($tender->organization)
                        <p class="!text-2xl lg:!text-lg text-blue-600 !font-medium leading-snug">{{ $tender->organization }}</p>
                    @endif
                </div>

                <!-- Tender information table -->
                @if (count($infoRows))
                    <div class="mb-6">
                        <h3 class="!text-3xl lg:!text-lg !font-semibold text-gray-900 mb-3 leading-tight">Tender Information</h3>
                        <div class="overflow-hidden rounded-lg border border-gray-200">
                            <table class="w-full !text-xl lg:!text-sm">
                                <tbody>
                                    @foreach ($infoRows as $label => $value)
                                        <tr class="{{ $loop->odd ? 'bg-gray-50' : 'bg-white' }}">
                                            <th class="text-left font-medium text-gray-600 px-4 py-2 w-1/3 align-top">{{ $label }}</th>
                                            <td class="px-4 py-2 text-gray-900">{{ $value }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                @if ($tender->description)
                    <div class="mb-6">
                        <h3 class="!text-3xl lg:!text-lg !font-semibold text-gray-900 mb-3 leading-tight">Description / Scope of Work</h3>
                        <div class="!text-2xl lg:!text-base text-gray-700 leading-relaxed space-y-3">
                            {!! $tender->description !!}
                        </div>
                    </div>
                @endif

                @foreach ($lists as $field => [$heading, $dot])
                    @php $items = $tender->listOf($field); @endphp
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

                <!-- Submission -->
                @if ($tender->submission_address || $tender->contact_person || $tender->contact_email || $tender->contact_phone)
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <h3 class="!text-3xl lg:!text-lg !font-semibold text-blue-900 mb-3 leading-tight">📩 Submission & Contact</h3>
                        <div class="!text-xl lg:!text-base text-blue-800 space-y-2">
                            @if ($tender->submission_address)
                                <p><span class="font-semibold">Submit to:</span> {!! nl2br(e($tender->submission_address)) !!}</p>
                            @endif
                            @if ($tender->contact_person)
                                <p><span class="font-semibold">Contact Person:</span> {{ $tender->contact_person }}</p>
                            @endif
                            @if ($tender->contact_email)
                                <p><span class="font-semibold">Email:</span> <a href="mailto:{{ $tender->contact_email }}" class="underline">{{ $tender->contact_email }}</a></p>
                            @endif
                            @if ($tender->contact_phone)
                                <p><span class="font-semibold">Phone:</span> <a href="tel:{{ $tender->contact_phone }}" class="underline">{{ $tender->contact_phone }}</a></p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-8 space-y-6">
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                        <div class="p-4 {{ $tender->is_open ? 'bg-green-600' : 'bg-gray-600' }} text-white">
                            <h4 class="!font-semibold !text-2xl lg:!text-base">
                                {{ $tender->is_open ? 'Accepting Submissions' : 'Submission Closed' }}
                            </h4>
                            @if ($tender->is_open && $tender->submission_deadline)
                                <p class="!text-xl lg:!text-sm opacity-90">Closes {{ $tender->submission_deadline->diffForHumans() }}</p>
                            @endif
                        </div>
                        @if (count($dateRows))
                            <ul class="divide-y divide-gray-100">
                                @foreach ($dateRows as $label => $value)
                                    <li class="px-4 py-3 !text-xl lg:!text-sm">
                                        <span class="block text-gray-500">{{ $label }}</span>
                                        <span class="font-semibold text-gray-900">{{ $value }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        @if ($tender->document)
                            <div class="p-4 border-t border-gray-200">
                                <a href="{{ $tender->document_url }}" target="_blank"
                                   class="flex justify-center items-center w-full px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors !text-xl lg:!text-base">
                                    <svg class="w-5 h-5 lg:w-4 lg:h-4 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    Download Tender Document
                                </a>
                            </div>
                        @endif
                    </div>

                    @if ($otherTenders->count())
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                            <h4 class="!font-semibold text-gray-900 mb-3 !text-2xl lg:!text-base">Other Open Tenders</h4>
                            <ul class="space-y-2 !text-xl lg:!text-sm">
                                @foreach ($otherTenders as $other)
                                    <li>
                                        <a href="{{ route('tenders.show', $other->id) }}" class="block px-3 py-2 rounded-md border border-gray-200 text-blue-700 hover:bg-blue-50">
                                            <span class="font-medium">{{ $other->title }}</span>
                                            @if ($other->submission_deadline)
                                                <span class="block !text-lg lg:!text-xs text-gray-500">Deadline: {{ $other->submission_deadline->format('d M Y') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@include('layouts.web.footer')
