@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">Edit Customer: {{ $user->name }}</h2>
    
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-medium mb-2">Name</label>
            <input type="text" name="name" id="name" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="{{ old('name', $user->name) }}" required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-6">
            <label for="expired_at" class="block text-gray-700 font-medium mb-2">Expiry Date</label>
            <input type="date" name="expired_at" id="expired_at" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="{{ old('expired_at', $user->expired_at->format('Y-m-d')) }}" 
                   min="{{ date('Y-m-d') }}" required>
            @error('expired_at')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-between items-center">
            <a href="{{ route('users.show', $user) }}" class="text-gray-600 hover:text-gray-800">
                &larr; Back to Details
            </a>
            <div class="space-x-3">
                <button type="button" 
                        onclick="window.location='{{ route('users.show', $user) }}'"
                        class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Update Customer
                </button>
            </div>
        </div>
    </form>
</div>

<div class="mt-6 bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Danger Zone</h3>
    <div class="flex justify-between items-center">
        <div>
            <p class="text-sm text-gray-600">
                Permanently delete this customer. This action cannot be undone.
            </p>
        </div>
        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this customer? This action cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                Delete Customer
            </button>
        </form>
    </div>
</div>
@endsection
