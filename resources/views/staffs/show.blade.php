@extends('layouts.app')

@section('title', 'Staff Details')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white rounded-xl shadow-lg">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-4xl font-bold text-gray-800">{{ $staff->name }}</h1>
        <span class="text-gray-500 font-medium text-lg">{{ $staff->national_id }}</span>
    </div>

    <!-- Current Assigned Assets -->
    <div class="mb-10">
        <h2 class="text-2xl font-semibold text-gray-700 mb-4">Current Assigned Assets</h2>
        @if($currentAssets->isEmpty())
        <p class="text-gray-500 italic">No assets currently assigned.</p>
        @else
        <div class="overflow-x-auto rounded-lg shadow-md">
            <table class="min-w-full divide-y divide-gray-300 border border-gray-300">
                <thead class="bg-gradient-to-r from-blue-400 to-blue-600 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Asset Number</th>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($currentAssets as $asset)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3 font-medium text-gray-700">{{ $asset->asset_number }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $asset->type }}</td>
                        <td class="px-6 py-3">
                            <span class="px-3 py-1 rounded-full font-semibold text-xs
                                    border border-green-500 text-green-600 bg-green-50">
                                {{ $asset->status }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-gray-500">{{ $asset->assigned_date ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <!-- Asset Assignment History -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-700 mb-4">Asset Assignment History</h2>
        @if(empty($history))
        <p class="text-gray-500 italic">No assignment history.</p>
        @else
        <div class="overflow-x-auto rounded-lg shadow-md">
            <table class="min-w-full divide-y divide-gray-300 border border-gray-300">
                <thead class="bg-gradient-to-r from-gray-700 to-gray-900 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Asset Number</th>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-medium uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($history as $record)
                    @php
                    $asset = \App\Models\Asset::find($record['asset_id']);
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3 font-medium text-gray-700">{{ $asset->asset_number ?? 'Deleted Asset' }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $asset->type ?? '-' }}</td>
                        <td class="px-6 py-3">
                            <span class="px-3 py-1 rounded-full  font-semibold text-xs
                                        @if(strtolower($record['type']) === 'assigned') border border-green-500 text-green-600 bg-green-50
                                        @elseif(strtolower($record['type']) === 'discarded') border border-red-400 text-red-600 bg-red-50
                                        @else border border-yellow-500 text-yellow-600 bg-yellow-50
                                        @endif">
                                {{ ucfirst($record['type']) }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-gray-500">{{ $record['date'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <!-- Back Button -->
    <div class="text-right mt-6">
        <a href="{{ route('staffs.index') }}"
            class="inline-block bg-gray-600 text-white px-5 py-2 rounded-lg hover:bg-gray-700 transition">
            Back
        </a>
    </div>

</div>
@endsection