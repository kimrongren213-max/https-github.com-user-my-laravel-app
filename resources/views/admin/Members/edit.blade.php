@extends('admin.layouts.app')

@section('content')
<div class="flex justify-center items-start min-h-screen bg-gray-50 py-12 px-4">

    <div class="bg-white shadow-xl hover:shadow-2xl rounded-3xl w-full max-w-lg transition-all duration-300 border border-gray-100">
        <div class="p-8">

            <h4 class="text-3xl font-extrabold text-gray-800 text-center mb-8 flex items-center justify-center gap-2">
                <span class="text-pink-500">✏️</span> Edit Member
            </h4>

            <form action="{{ route('members.update', $member->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-700 font-semibold mb-2 text-sm">Name</label>
                    <input type="text"
                           name="name"
                           class="w-full border border-gray-300 rounded-xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-400 shadow-sm transition"
                           value="{{ $member->name }}"
                           required>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2 text-sm">Email</label>
                    <input type="email"
                           name="email"
                           class="w-full border border-gray-300 rounded-xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-400 shadow-sm transition"
                           value="{{ $member->email }}"
                           required>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2 text-sm">Phone</label>
                    <input type="text"
                           name="phone"
                           class="w-full border border-gray-300 rounded-xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-400 shadow-sm transition"
                           value="{{ $member->phone }}"
                           placeholder="Optional">
                </div>

                <div class="flex justify-between items-center pt-6 border-t border-gray-50 mt-2">
                    <a href="{{ route('members.index') }}"
                       class="px-6 py-3 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-50 hover:scale-105 transition transform font-medium text-sm">
                        ← Back
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-pink-500 text-white font-semibold shadow-lg hover:bg-pink-600 hover:scale-105 transition transform text-sm">
                        🔄 Update Member
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection