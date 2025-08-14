@extends('layouts.app')

@section('title', 'Add Asset')

@section('content')
<form action="{{ route('assets.store') }}" method="POST" class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md space-y-6">
    @csrf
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
        <label class="block text-gray-700 font-medium mb-1">Asset Number</label>
        <input type="text" name="asset_number" value="{{ old('asset_number') }}" placeholder="A1001"
            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
    </div>

    <div>
        <label class="block text-gray-700 font-medium mb-1">Type</label>
        <select name="type"
            class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
            <option value="">select</option>
            @foreach(App\Enums\AssetTypeEnum::all() as $type)
            <option value="{{ $type }}" @if(old('type')==$type) selected @endif>{{ $type }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-gray-700 font-medium mb-1">Purchased Date</label>
        <input type="date" name="purchased_date" value="{{ old('purchased_date') }}"
            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
    </div>

    <div>
        <label class="block text-gray-700 font-medium mb-1">Last Returned Date</label>
        <input type="date" name="last_returned_date" value="{{ old('last_returned_date') }}"
            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent">
    </div>

    <div class="flex gap-1">
        <button type="submit"
            class="bg-blue-500 text-white font-semibold px-6 py-2 rounded hover:bg-blue-600 transition duration-200">
            Save
        </button>
          <a href="{{ route('assets.index') }}"
            class="bg-gray-400 text-white font-semibold px-6 py-2 rounded hover:bg-gray-500 transition duration-200">
            Back
        </a>
    </div>
</form>
@endsection
