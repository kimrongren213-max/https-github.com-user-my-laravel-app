@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        
        {{-- Header Section --}}
        <div class="mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-rose-600 text-white p-8 rounded-2xl shadow-lg border-l-4 border-pink-400">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div>
                        <h2 class="text-3xl font-bold mb-2 flex items-center gap-3">
                            👥 Members Management
                        </h2>
                        <p class="text-pink-100">គ្រប់គ្រងសមាជិក និងអតិថិជនទាំងអស់នៅទីនេះ</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('members.create') }}" 
                           class="flex items-center gap-2 px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                            ➕ Add Member
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg shadow-md flex items-center justify-between animate-fade-in-down">
            <div class="flex items-center gap-3">
                <span class="text-2xl">✅</span>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-600 font-bold text-xl">&times;</button>
        </div>
        @endif

        {{-- Table Section --}}
        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="bg-gradient-to-r from-gray-100 to-gray-50 border-b-2 border-gray-300 text-left">
                            <th class="px-6 py-4 text-gray-700 font-bold text-sm uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-gray-700 font-bold text-sm uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-gray-700 font-bold text-sm uppercase tracking-wider">Contact Info</th>
                            <th class="px-6 py-4 text-gray-700 font-bold text-sm uppercase tracking-wider text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($members as $member)
                        <tr class="hover:bg-pink-50 transition duration-200 border-l-4 border-transparent hover:border-pink-500">
                            <td class="px-6 py-4 text-gray-600 font-semibold">
                                {{ str_pad($member->id, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 rounded-full bg-gradient-to-tr from-pink-400 to-rose-400 flex items-center justify-center text-white font-bold shadow-md text-lg">
                                        {{ substr($member->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="text-gray-900 font-bold block">{{ $member->name }}</span>
                                        <span class="text-xs text-gray-500">Member</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-2">
                                    <span class="text-gray-800 flex items-center gap-2 bg-blue-50 px-3 py-1 rounded-full text-sm w-fit">
                                        📧 {{ $member->email }}
                                    </span>
                                    @if($member->phone)
                                    <span class="text-gray-800 text-sm flex items-center gap-2 bg-green-50 px-3 py-1 rounded-full w-fit">
                                        📱 {{ $member->phone }}
                                    </span>
                                    @else
                                    <span class="text-gray-400 text-sm flex items-center gap-2 bg-gray-100 px-3 py-1 rounded-full w-fit">
                                        📱 No phone
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('members.edit', $member->id) }}" 
                                       class="px-3 py-2 text-blue-600 hover:bg-blue-100 hover:text-blue-700 rounded-lg transition font-bold text-sm" title="Edit">
                                        ✏️ Edit
                                    </a>
                                    
                                    <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="inline-block">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="button" 
                                                onclick="if(confirm('តើអ្នកពិតជាចង់លុបសមាជិកនេះមែនទេ?')) this.closest('form').submit();"
                                                class="px-3 py-2 text-red-600 hover:bg-red-100 hover:text-red-700 rounded-lg transition font-bold text-sm" title="Delete">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <span class="text-6xl mb-4">👥</span>
                                    <p class="text-gray-600 font-semibold text-lg mb-2">មិនមានទិន្នន័យសមាជិកទេ</p>
                                    <p class="text-gray-500 text-sm">ចាប់ផ្តើមដោយ <a href="{{ route('members.create') }}" class="text-pink-600 hover:underline font-bold">បង្កើតសមាជិកថ្មី</a></p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            @if($members->hasPages())
            <div class="px-6 py-4 border-t-2 border-gray-200 bg-gray-50">
                {{ $members->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection