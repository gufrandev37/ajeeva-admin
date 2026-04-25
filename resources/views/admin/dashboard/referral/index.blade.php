{{-- ══════════════════════════════════════════════════════════════
    resources/views/admin/dashboard/referral/index.blade.php
══════════════════════════════════════════════════════════════ --}}
@extends('admin.layouts.app')
@section('title', 'Referral Dashboard')

@section('content')
<div class="p-6 space-y-6 overflow-y-auto flex-1"
     x-data="{ expandedUser: null }">

    <h2 class="text-xl font-semibold">👥 Affiliate / Referral Dashboard</h2>

    {{-- Global Settings Form --}}
    <form method="POST" action="{{ route('admin.referral.settings') }}">
        @csrf
        <div class="grid grid-cols-3 gap-6 bg-white border border-gray-300 p-4 rounded-lg shadow-sm">
            <div>
                <label class="text-sm text-gray-600">Referrer Points (Me)</label>
                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="number" name="referrer_points"
                       value="{{ $settings->referrer_points ?? 100 }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2 text-sm
                              focus:outline-none focus:ring-1 focus:ring-blue-300">
            </div>
            <div>
                <label class="text-sm text-gray-600">Referred User Points (Friend)</label>
                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="number" name="referred_points"
                       value="{{ $settings->referred_points ?? 50 }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2 text-sm
                              focus:outline-none focus:ring-1 focus:ring-blue-300">
            </div>
            <div>
                <label class="text-sm text-gray-600">Limit on Referrals Per User</label>
                <input class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:border-[#86b7fe] focus:ring-2 focus:ring-[#0d6efd40]" type="number" name="referral_limit"
                       value="{{ $settings->referral_limit ?? 10 }}"
                       class="w-full mt-1 border border-gray-300 rounded-lg px-3 py-2 text-sm
                              focus:outline-none focus:ring-1 focus:ring-blue-300">
            </div>
        </div>
        <div class="flex justify-end mt-3">
            <button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" type="submit"
                    class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                Save Settings
            </button>
        </div>
    </form>

    {{-- Main Table --}}
    <div class="overflow-x-auto border border-gray-300 rounded-lg bg-white shadow-sm">
        <table class="min-w-full text-sm" class="w-full text-sm text-left border-collapse">
            <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="bg-gray-100 border-b border-gray-300">
                <tr class="hover:bg-gray-50 transition">
                    @foreach(['User','Phone','Joining Date','Referral Code','Total Referrals','Earnings','Action'] as $h)
                        <th class="px-4 py-3 text-left font-semibold" class="px-4 py-2 border-r border-gray-300 last:border-r-0">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                @php
                    $referralLimit  = $settings->referral_limit  ?? 10;
                    $referrerPoints = $settings->referrer_points  ?? 100;
                    $referredPoints = $settings->referred_points  ?? 50;
                    $referralCount  = count($user->referrals ?? []);
                    $earnings       = $referralCount * ($referrerPoints + $referredPoints);
                    $referralsJson  = json_encode($user->referrals ?? []);
                @endphp
                <tr class="hover:bg-gray-50 transition" class="hover:"
                    x-data="{ referrals: {!! $referralsJson !!} }">
                    <td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">{{ $user->name }}</td>
                    <td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">{{ $user->phone }}</td>
                    <td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">
                        {{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('d M Y') : '—' }}
                    </td>
                    <td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300 font-mono">{{ $user->referral_code ?? '—' }}</td>
                    <td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300">{{ $referralCount }} / {{ $referralLimit }}</td>
                    <td class="px-4 py-3" class="px-4 py-2 border-t border-r border-gray-300 font-medium">₹{{ $earnings }}</td>
                    <td class="px-4 py-3" class="px-4 py-2 border-t">
                        <span @click="expandedUser = (expandedUser === {{ $user->id }}) ? null : {{ $user->id }}"
                              class="text-blue-600 cursor-pointer hover:underline"
                              x-text="expandedUser === {{ $user->id }} ? 'Hide Users' : 'View Users'">
                        </span>
                    </td>
                </tr>

                {{-- Expanded Referrals Row --}}
                <tr class="hover:bg-gray-50 transition" x-data="{ uid: {{ $user->id }} }"
                    x-show="expandedUser === {{ $user->id }}" x-cloak>
                    <td class="px-4 py-3" colspan="7" class="px-4 py-3  border-t">
                        @if(count($user->referrals ?? []) > 0)
                            <h4 class="font-medium mb-2">Users Referred by {{ $user->name }}</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm" class="w-full text-sm border border-gray-300 rounded-lg bg-white">
                                    <th class="px-4 py-3 text-left font-semibold"ead class="bg-gray-100 text-xs uppercase text-gray-600" class="bg-gray-100">
                                        <tr class="hover:bg-gray-50 transition">
                                            @foreach(['Name','Phone','Joining Date','Earnings'] as $h)
                                                <th class="px-4 py-3 text-left font-semibold" class="px-3 py-2 border border-gray-300 text-left">{{ $h }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($user->referrals as $ref)
                                        <tr class="hover:bg-gray-50 transition" class="hover:">
                                            <td class="px-4 py-3" class="px-3 py-2 border border-gray-300">{{ $ref->name ?? '—' }}</td>
                                            <td class="px-4 py-3" class="px-3 py-2 border border-gray-300">{{ $ref->phone ?? '—' }}</td>
                                            <td class="px-4 py-3" class="px-3 py-2 border border-gray-300">
                                                {{ isset($ref->created_at) ? \Carbon\Carbon::parse($ref->created_at)->format('d M Y') : '—' }}
                                            </td>
                                            <td class="px-4 py-3" class="px-3 py-2 border border-gray-300 font-medium">
                                                ₹{{ $settings->referred_points ?? 50 }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-gray-500 text-sm">No users have used this referral code yet.</p>
                        @endif
                    </td>
                </tr>
                @empty
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3" colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No referral data found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection