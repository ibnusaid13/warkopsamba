@extends('layouts.dashboard')

@section('title', 'Pesan Masuk')
@section('page-title', 'Pesan Masuk')
@section('page-subtitle', 'Pesan dari pengunjung website')

@section('content')

<div class="space-y-4">
    @forelse($contacts as $contact)
        <div class="bg-white rounded-2xl border {{ $contact->is_read ? 'border-gray-100' : 'border-samba-yellow' }} shadow-sm p-6">
            <div class="flex items-start justify-between">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-samba-latte flex items-center justify-center
                                text-samba-dark font-bold flex-shrink-0">
                        {{ strtoupper(substr($contact->nama, 0, 1)) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-samba-dark">{{ $contact->nama }}</span>
                            @if(!$contact->is_read)
                                <span class="text-xs bg-samba-yellow text-samba-dark font-bold px-2 py-0.5 rounded-full">
                                    BARU
                                </span>
                            @endif
                        </div>
                        <a href="mailto:{{ $contact->email }}" class="text-samba-coffee text-sm hover:underline">
                            {{ $contact->email }}
                        </a>
                        <p class="text-gray-700 mt-2 leading-relaxed">{{ $contact->pesan }}</p>
                    </div>
                </div>
                <div class="flex flex-col items-end gap-2 flex-shrink-0">
                    <span class="text-gray-400 text-xs">{{ $contact->created_at->diffForHumans() }}</span>
                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                          onsubmit="return confirm('Hapus pesan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-600 text-xs font-semibold">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl p-16 text-center border border-gray-100">
            <span class="text-5xl">📭</span>
            <p class="text-gray-500 mt-3">Tidak ada pesan masuk.</p>
        </div>
    @endforelse

    @if($contacts->hasPages())
        <div class="mt-4">{{ $contacts->links() }}</div>
    @endif
</div>

@endsection