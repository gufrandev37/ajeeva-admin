{{-- resources/views/admin/dashboard/returns/index.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Return List')

@section('content')
<div class="flex-1 overflow-y-auto p-4 "
     x-data="{
         modalOpen: false,
         modalReason: '',
         modalMedia: [],
         isImage(url) { return /\.(jpeg|jpg|gif|png|webp)$/i.test(url); },
         isVideo(url) { return /\.(mp4|webm|ogg)$/i.test(url); },
         openModal(reason, media) {
             this.modalReason = reason;
             this.modalMedia  = media;
             this.modalOpen   = true;
         }
     }">

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 rounded-xl shadow-sm border border-gray-200">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-700">Return List</h2>
        <form method="GET" action="{{ route('admin.returns.index') }}" id="returnFilter">
            <select class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" name="status" onchange="document.getElementById('returnFilter').submit()"
                    class="px-3 py-2 border border-gray-300 focus:outline-none focus:ring-1
                           focus:ring-primary-500 text-sm rounded-md shadow-sm text-gray-600">
                <option value="all"       {{ ($filters['status'] ?? 'all') === 'all'       ? 'selected':'' }}>All Return Statuses</option>
                <option value="Pending"   {{ ($filters['status'] ?? '') === 'Pending'   ? 'selected':'' }}>Pending</option>
                <option value="Completed" {{ ($filters['status'] ?? '') === 'Completed' ? 'selected':'' }}>Completed</option>
                <option value="Rejected"  {{ ($filters['status'] ?? '') === 'Rejected'  ? 'selected':'' }}>Rejected</option>
            </select>
        </form>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full text-sm" class="min-w-full divide-y divide-gray-100">
            <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="">
                <tr class="hover:bg-gray-50 transition">
                    @foreach(['Sr No.','ID','Order By','Items','Return Date','Total','Return Status','Action'] as $h)
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                            {{ $h }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($returns as $i => $ret)
                @php
                    $rsc = match($ret->return_status ?? '') {
                        'Pending'   => 'bg-yellow-100 text-yellow-800',
                        'Completed' => 'bg-green-100 text-green-800',
                        'Rejected'  => 'bg-red-100 text-red-800',
                        default     => 'bg-gray-100 text-gray-800',
                    };
                    // media is stored as JSON array of URLs in DB
                    $mediaJson = json_encode($ret->media ?? []);
                    $reasonEsc = addslashes($ret->reason ?? '');
                @endphp
                <tr class="hover:bg-gray-50 transition" class="hover: transition duration-150">
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $returns->firstItem() + $i }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm font-medium text-gray-800 whitespace-nowrap">{{ $ret->return_id ?? $ret->id }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $ret->order_by ?? '—' }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ $ret->items_count ?? 0 }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                        {{ $ret->return_date ? \Carbon\Carbon::parse($ret->return_date)->format('d M Y') : '—' }}
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">₹{{ number_format($ret->total ?? 0, 2) }}</td>
                    <td class="px-4 py-3" class="px-4 py-3 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $rsc }}">{{ $ret->return_status ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3" class="px-4 py-3 whitespace-nowrap relative" x-data="{ open: false }">
                        <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" @click="open = !open" @click.outside="open = false"
                                class="flex items-center justify-center w-6 h-6 rounded-full hover:bg-gray-100 transition">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak class="absolute right-0 mt-2 w-36 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                            <div class="py-1">
                                {{-- View: opens inline modal --}}
                                <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" @click="openModal('{{ $reasonEsc }}', {!! $mediaJson !!}); open = false"
                                        class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg> View
                                </button>
                                <a href="{{ route('admin.returns.edit', $ret->id) }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg> Edit
                                </a>
                                <form method="POST" action="{{ route('admin.returns.destroy', $ret->id) }}"
                                      onsubmit="return confirm('Delete this return?')">
                                    @csrf @method('DELETE')
                                    <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="submit" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="hover:bg-gray-50 transition"><td class="px-4 py-3" colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">No returns found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($returns->hasPages())
    <div class="flex justify-end items-center mt-6 gap-2">
        <a href="{{ $returns->previousPageUrl() }}"
           class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 {{ $returns->onFirstPage() ? 'opacity-50 pointer-events-none':'' }}">Previous</a>
        <div class="flex gap-1">
            @foreach($returns->getUrlRange(1,$returns->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="px-3 py-1 text-sm rounded-md {{ $returns->currentPage()===$page ? 'bg-yellow-200 text-yellow-800 font-medium':'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">{{ $page }}</a>
            @endforeach
        </div>
        <a href="{{ $returns->nextPageUrl() }}"
           class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 {{ !$returns->hasMorePages() ? 'opacity-50 pointer-events-none':'' }}">Next</a>
    </div>
    @endif

</div>

{{-- ── ReturnListModal (inline — replaces ReturnListModal.jsx) ─── --}}
<div x-show="modalOpen" x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     style="background: rgba(0,0,0,0.5)">
    <div class="flex items-center justify-center min-h-screen px-4 py-8">
        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-xl my-8 mx-auto p-6">

            <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                <h3 class="text-xl font-semibold text-gray-800">Return Details</h3>
                <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" @click="modalOpen = false"
                        class="text-gray-400 hover:text-gray-600 transition text-xl font-bold">✕</button>
            </div>

            <div class="mt-4">
                {{-- Reason --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Reason for Return</label>
                    <div class="mt-1 p-3 border border-gray-300 rounded-md  text-gray-800 text-sm"
                         x-text="modalReason || 'No reason provided.'">
                    </div>
                </div>

                {{-- Media --}}
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Uploaded Media</label>
                    <template x-if="modalMedia && modalMedia.length > 0">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <template x-for="(item, idx) in modalMedia" :key="idx">
                                <div class="relative w-full overflow-hidden rounded-lg shadow-md border border-gray-200">
                                    <template x-if="isImage(item)">
                                        <img :src="item" :alt="'Media ' + (idx+1)"
                                             class="w-full h-auto object-cover">
                                    </template>
                                    <template x-if="isVideo(item)">
                                        <video controls class="w-full h-auto object-cover">
                                            <source :src="item" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </template>
                                    <template x-if="!isImage(item) && !isVideo(item)">
                                        <div class="flex items-center justify-center h-24 p-4 text-center text-sm text-gray-500 bg-gray-100">
                                            Unsupported file type.
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>
                    <template x-if="!modalMedia || modalMedia.length === 0">
                        <p class="text-sm text-gray-500">No images or videos uploaded.</p>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
@endsection