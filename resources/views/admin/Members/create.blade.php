@extends('admin.layouts.app')

@section('title', 'Create Member')
@section('page-title', 'Create Member')

@section('content')
<div class="flex justify-center items-center min-h-[80vh] px-4">
    <div class="w-full max-w-md p-8 bg-white rounded-2xl shadow-lg border border-gray-100">
        {{-- Header --}}
        <h2 class="text-center text-3xl font-bold text-gray-800 mb-6 flex items-center justify-center gap-2">
            <span class="text-pink-500">💄</span> Create Member
        </h2>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-lg border border-red-200 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('members.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Name --}}
            <div>
                <label class="block font-semibold mb-2 text-gray-700 text-sm">Name</label>
                <input type="text" name="name" required
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-pink-200 focus:border-pink-400 outline-none transition">
            </div>

            {{-- Email --}}
            <div>
                <label class="block font-semibold mb-2 text-gray-700 text-sm">Email</label>
                <input type="email" name="email" required
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-pink-200 focus:border-pink-400 outline-none transition">
            </div>

            {{-- Phone --}}
            <div>
                <label class="block font-semibold mb-2 text-gray-700 text-sm">Phone</label>
                <input type="text" name="phone" 
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-pink-200 focus:border-pink-400 outline-none transition">
            </div>

            {{-- Buttons --}}
            <div class="flex justify-between mt-8 pt-4 border-t border-gray-50">
                <a href="{{ route('members.index') }}" 
                   class="px-5 py-2.5 rounded-lg text-gray-600 border border-gray-300 hover:bg-gray-50 transition font-medium text-sm">
                    ← Cancel
                </a>
                <button type="submit" 
                    class="px-5 py-2.5 rounded-lg bg-pink-500 text-white font-semibold hover:bg-pink-600 transition shadow-lg shadow-pink-200 hover:shadow-xl text-sm">
                    💾 Save Member
                </button>
            </div>
        </form>
    </div>
</div>
@endsection