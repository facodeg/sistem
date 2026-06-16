@extends('frontend.layouts.main')

@section('content')
<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Notifikasi</h5>
        </div>
        <div class="card-body">
            @forelse($notifikasi as $notif)
            <div class="border-bottom py-3 {{ $notif->dibaca_pada ? '' : 'bg-light' }}">
                <div class="d-flex justify-content-between">
                    <h6 class="mb-1 {{ $notif->dibaca_pada ? 'text-muted' : 'fw-bold' }}">
                        {{ $notif->judul }}
                    </h6>
                    <small class="text-muted">{{ $notif->created_at?->diffForHumans() }}</small>
                </div>
                <p class="mb-1 small">{{ $notif->pesan }}</p>
                @unless($notif->dibaca_pada)
                <form method="POST" action="{{ route('pemohon.notifikasi.baca', $notif->id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary">Tandai dibaca</button>
                </form>
                @endunless
            </div>
            @empty
            <p class="text-muted text-center py-4">Belum ada notifikasi.</p>
            @endforelse

            {{ $notifikasi->links() }}
        </div>
    </div>
</div>
@endsection
