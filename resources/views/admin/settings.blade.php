@extends('layouts.admin')

@section('title', 'System Settings')

@section('content')

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-6">System Settings</h2>
    
    <div class="space-y-6">
        <div class="border-b pb-4">
            <h3 class="font-semibold text-gray-900 mb-2">Platform Information</h3>
            <p class="text-sm text-gray-600">Event Management System v1.0</p>
            <p class="text
            <p class="text-sm text-gray-600">Laravel {{ app()->version() }}</p>
            <p class="text-sm text-gray-600">PHP {{ phpversion() }}</p>
        </div>

        <div class="border-b pb-4">
            <h3 class="font-semibold text-gray-900 mb-2">Database Status</h3>
            <p class="text-sm text-gray-600">
                <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                Connected
            </p>
        </div>

        <div class="border-b pb-4">
            <h3 class="font-semibold text-gray-900 mb-2">System Maintenance</h3>
            <p class="text-sm text-gray-600 mb-3">Perform system maintenance tasks</p>
            <button class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-sm">
                Clear Cache
            </button>
        </div>

        <div>
            <h3 class="font-semibold text-gray-900 mb-2">Email Configuration</h3>
            <p class="text-sm text-gray-600 mb-3">Configure email settings for notifications</p>
            <a href="#" class="text-blue-600 hover:underline text-sm">Configure Email Settings →</a>
        </div>
    </div>
</div>

@endsection