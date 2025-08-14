@extends('layouts.app')
@section('title','All Staffs')
@section('content')

<h1 class="text-2xl font-bold mb-4">Staff List</h1>

<table class="min-w-full divide-y divide-gray-200 border border-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Staff Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        @foreach($staffs as $staff)
        <tr>
            <td class="px-6 py-4">{{ $staff->name }}</td>
            <td class="px-6 py-4">{{ $staff->department }}</td>
            <td class="px-6 py-4">
                <a href="{{ route('staffs.show',$staff) }}" class="inline-block px-2 py-1 border border-blue-500 text-blue-500 rounded hover:bg-blue-50 hover:border-blue-600 hover:text-blue-600 transition">History Assets</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="text-right mt-6">
    <a href="{{ route('assets.index') }}"
        class="inline-block bg-gray-600 text-white px-5 py-2 rounded-lg hover:bg-gray-700 transition">
        All Assets
    </a>
</div>
@endsection