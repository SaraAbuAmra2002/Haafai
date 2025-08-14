@extends('layouts.app')

@section('title', 'All Assets')

@section('content')
@if(session('success'))
<div class="mb-4 p-4 text-green-800 bg-green-100 border border-green-300 rounded">
  {{ session('success') }}
</div>
@endif
<a href="{{ route('assets.create') }}"
  class="mb-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
  Add New Asset
</a>

<div class="overflow-x-auto">
  <table class="min-w-full divide-y divide-gray-200 border border-gray-200">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Asset Number</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned Staff</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned Date</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Discarded Date</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Returned Date</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
      @foreach($assets as $asset)
      <tr>
        <td class="px-6 py-4 whitespace-nowrap">{{ $asset->asset_number }}</td>
        <td class="px-6 py-4 whitespace-nowrap">{{ $asset->type }}</td>
        <td class="px-6 py-4 whitespace-nowrap">
          @php $status = strtolower($asset->status); @endphp
          <span class="px-3 py-1 rounded-full 
        @if($status === 'assigned') border border-green-400 text-green-600 bg-green-50
        @elseif($status === 'discarded') border border-red-400 text-red-600 bg-red-50
        @elseif($status === 'notassigned') border border-gray-400 text-gray-600 bg-gray-50
        @else border border-yellow-400 text-yellow-600 bg-yellow-50
        @endif">
            {{ ucfirst($asset->status) }}
          </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">{{ $asset->staff->name ?? '-' }}</td>
        <td class="px-6 py-4 whitespace-nowrap">{{ $asset->assigned_date ?? '-' }}</td>
        <td class="px-6 py-4 whitespace-nowrap">{{ $asset->discarded_date ?? '-' }}</td>
        <td class="px-6 py-4 whitespace-nowrap">{{ $asset->last_returned_date ?? '-' }}</td>
        <td class="px-6 py-4 whitespace-nowrap">
          <a href="{{ route('assets.edit', $asset) }}"
            class="inline-block px-2 py-1 border border-blue-500 text-blue-500 rounded hover:bg-blue-50 hover:border-blue-600 hover:text-blue-600 transition">
            Edit
          </a>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <div class="text-right mt-6">
    <a href="{{ route('staffs.index') }}"
      class="inline-block bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700 transition">
      All Staffs
    </a>
  </div>

</div>
@endsection