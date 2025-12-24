@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 bg-blue-600 text-white">
        <h2 class="text-2xl font-bold">Customer Details</h2>
    </div>
    
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Personal Information</h3>
                <dl class="mt-2 space-y-2">
                    <div class="border-b border-gray-100 pb-2">
                        <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->name }}</dd>
                    </div>
                    <div class="border-b border-gray-100 pb-2">
                        <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->email }}</dd>
                    </div>
                    <div class="border-b border-gray-100 pb-2">
                        <dt class="text-sm font-medium text-gray-500">Membership Number</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $user->membership_number }}</dd>
                    </div>
                </dl>
            </div>
            
            <div>
                <h3 class="text-lg font-medium text-gray-900">Membership Status</h3>
                <dl class="mt-2 space-y-2">
                    <div class="border-b border-gray-100 pb-2">
                        <dt class="text-sm font-medium text-gray-500">Membership Status</dt>
                        <dd class="mt-1">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $user->expired_at->isFuture() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $user->expired_at->isFuture() ? 'Active' : 'Expired' }}
                            </span>
                        </dd>
                    </div>
                    <div class="border-b border-gray-100 pb-2">
                        <dt class="text-sm font-medium text-gray-500">Expiration Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->expired_at->format('F j, Y') }}</dd>
                    </div>
                    <div class="border-b border-gray-100 pb-2">
                        <dt class="text-sm font-medium text-gray-500">Days Remaining</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($user->expired_at->isFuture())
                                {{ round($user->expired_at->diffInHours(now()) / 24) }} days
                            @else
                                Expired {{ $user->expired_at->diffForHumans() }}
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
        
        <div class="mt-8 flex justify-between">
            <a href="{{ route('users.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to List
            </a>
            <div class="space-x-3">
                <a href="{{ route('users.edit', $user) }}" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700">
                    Edit
                </a>
                <a href="{{ route('users.create') }}" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                    Add New Customer
                </a>
            </div>
        </div>
    </div>
</div>

<div class="mt-6 bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">API Access</h3>
    <p class="text-sm text-gray-600 mb-4">Use the following endpoint to validate this membership via API:</p>
    
    <div class="bg-gray-100 p-4 rounded-md overflow-x-auto">
        <code class="text-sm">
            GET {{ url('/api/validate-membership/' . $user->membership_number) }}
        </code>
    </div>
    
    <div class="mt-4">
        <h4 class="text-sm font-medium text-gray-900 mb-2">Example Response (Success):</h4>
        <pre class="bg-gray-100 p-4 rounded-md text-sm overflow-x-auto">
{
    "status": "success",
    "data": {
        "name": "{{ $user->name }}",
        "email": "{{ $user->email }}",
        "expired_at": "{{ $user->expired_at->toIso8601String() }}",
        "membership_number": "{{ $user->membership_number }}"
    }
}</pre>
        
        <h4 class="text-sm font-medium text-gray-900 mt-4 mb-2">Example Response (Error):</h4>
        <pre class="bg-gray-100 p-4 rounded-md text-sm overflow-x-auto">
{
    "status": "error",
    "message": "Invalid or expired membership number."
}</pre>
    </div>
</div>
@endsection
