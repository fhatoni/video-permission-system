<x-app-layout>
    <x-slot name="header">
        Access Requests
    </x-slot>

    <!-- Success Message -->
    @if(session('success'))
        <div class="fixed top-20 right-4 z-50 notification-slide-in">
            <div class="bg-emerald-500/90 backdrop-blur-lg text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 max-w-md border border-emerald-400/30">
                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Header Section -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <div class="badge badge-info">
                {{ $requests->total() }} Total Requests
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Customer
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Video
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Requested
                                </th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($requests as $request)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-gradient-to-r from-purple-500 to-blue-500 rounded-lg flex items-center justify-center text-white font-medium text-sm">
                                                {{ substr($request->user->name, 0, 1) }}
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">{{ $request->user->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $request->video->title }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if($request->status == 'pending')
                                            <span class="badge badge-warning">
                                                <div class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-1 animate-pulse"></div>
                                                Pending
                                            </span>
                                        @elseif($request->status == 'approved')
                                            @php
                                                $videoAccess = \App\Models\VideoAccess::where('user_id', $request->user_id)
                                                                                     ->where('video_id', $request->video_id)
                                                                                     ->first();
                                            @endphp
                                            @if($videoAccess && $videoAccess->valid_until > now())
                                                <div class="flex flex-col">
                                                    <span class="badge badge-success mb-1">
                                                        <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1"></div>
                                                        Active
                                                    </span>
                                                    <span class="text-xs text-gray-500">
                                                        {{ $videoAccess->valid_until->diffForHumans() }}
                                                    </span>
                                                </div>
                                            @else
                                                <span class="badge badge-info">
                                                    <div class="w-1.5 h-1.5 bg-gray-500 rounded-full mr-1"></div>
                                                    Expired
                                                </span>
                                            @endif
                                        @else
                                            <span class="badge badge-info">
                                                <div class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1"></div>
                                                Rejected
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="text-sm text-gray-500">{{ $request->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                        @if($request->status == 'pending')
                                            <div class="flex items-center space-x-2">
                                                <!-- Approve Form with Duration -->
                                                <form action="{{ route('admin.access-requests.approve', $request) }}" method="POST" class="flex items-center space-x-2">
                                                    @csrf
                                                    <select name="duration_hours" class="text-xs border border-gray-300 rounded px-2 py-1 bg-white">
                                                        <option value="1">1 Hour</option>
                                                        <option value="24" selected>1 Day</option>
                                                        <option value="72">3 Days</option>
                                                        <option value="168">1 Week</option>
                                                        <option value="720">1 Month</option>
                                                    </select>
                                                    <button type="submit" class="btn-primary text-xs px-3 py-1">
                                                        Approve
                                                    </button>
                                                </form>
                                                
                                                <!-- Reject Button -->
                                                <form action="{{ route('admin.access-requests.reject', $request) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="btn-delete text-xs px-3 py-1"
                                                            onclick="return confirm('Are you sure you want to reject this request?')">
                                                        Reject
                                                    </button>
                                                </form>
                                            </div>
                                        @elseif($request->status == 'approved')
                                            @php
                                                $videoAccess = \App\Models\VideoAccess::where('user_id', $request->user_id)
                                                                                     ->where('video_id', $request->video_id)
                                                                                     ->first();
                                            @endphp
                                            <div class="flex items-center space-x-2">
                                                <!-- Extend Access Form -->
                                                <form action="{{ route('admin.access-requests.extend', $request) }}" method="POST" class="flex items-center space-x-2">
                                                    @csrf
                                                    <select name="duration_hours" class="text-xs border border-gray-300 rounded px-2 py-1 bg-white">
                                                        <option value="1">+1 Hour</option>
                                                        <option value="24" selected>+1 Day</option>
                                                        <option value="72">+3 Days</option>
                                                        <option value="168">+1 Week</option>
                                                    </select>
                                                    <button type="submit" class="btn-primary text-xs px-3 py-1">
                                                        Extend
                                                    </button>
                                                </form>
                                                
                                                <!-- Revoke Access Button -->
                                                <form action="{{ route('admin.access-requests.revoke', $request) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="btn-delete text-xs px-3 py-1"
                                                            onclick="return confirm('Are you sure you want to revoke access for this user?')">
                                                        Revoke
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-gray-400 italic">Rejected</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">No access requests</h3>
                                            <p class="text-gray-500">All requests have been processed</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
        @if($requests->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</x-app-layout>