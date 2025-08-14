@extends('layouts.app')

@section('title', 'Edit Asset')

@section('content')
<form action="{{ route('assets.update', $asset) }}" method="POST" class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md space-y-6">
    @csrf
    @method('PUT')

    @if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div>
        <label class="block text-gray-700 font-medium mb-1">Type</label>
        <select name="type" required
            class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
            @foreach(App\Enums\AssetTypeEnum::all() as $type)
            <option value="{{ $type }}" @if(old('type', $asset->type) == $type) selected @endif>{{ $type }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-gray-700 font-medium mb-1">Status</label>
        <select name="status" id="status" required
            class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
            @foreach(App\Enums\AssetStatusEnum::all() as $status)
            <option value="{{ $status }}" @if(old('status', $asset->status) == $status) selected @endif>{{ $status }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-gray-700 font-medium mb-1">Assign to Staff</label>
        <select name="staff_id" id="staff_id"
            class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
            <option value="">-- Select Staff --</option>
            @foreach($staffs as $staff)
            <option value="{{ $staff->id }}" @if(old('staff_id', $asset->staff_id) == $staff->id) selected @endif>
                {{ $staff->name }}
            </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-gray-700 font-medium mb-1">Purchased Date</label>
        <input type="date" name="purchased_date" value="{{ old('purchased_date', $asset->purchased_date) }}" required
            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
    </div>

    <div class="flex justify-between">
        <a href="{{ route('assets.index') }}"
            class="bg-gray-400 text-white font-semibold px-6 py-2 rounded hover:bg-gray-500 transition duration-200">
            Back
        </a>
        <button type="submit"
            class="bg-green-500 text-white font-semibold px-6 py-2 rounded hover:bg-green-600 transition duration-200">
            Update
        </button>
    </div>
</form>
@endsection
