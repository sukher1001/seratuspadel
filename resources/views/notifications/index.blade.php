@extends('layouts.default')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Notifikasi</h4>
                    @if ($unreadCount > 0)
                        <button type="button" class="btn btn-sm btn-primary" id="notif-page-read-all">Tandai semua dibaca</button>
                    @endif
                </div>
                <div class="card-body">
                    @if ($notifications->isEmpty())
                        <p class="text-muted mb-0">Belum ada notifikasi.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th>Sumber</th>
                                        <th>Judul</th>
                                        <th>Detail</th>
                                        <th>Waktu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($notifications as $notif)
                                        <tr>
                                            <td>
                                                @if ($notif->is_read)
                                                    <span class="badge badge-light">Dibaca</span>
                                                @else
                                                    <span class="badge badge-primary">Baru</span>
                                                @endif
                                            </td>
                                            <td>{{ $notif->source }}</td>
                                            <td>
                                                <a href="{{ $notif->url ?: route('notifications.index') }}" data-notif-id="{{ $notif->id }}">{{ $notif->title }}</a>
                                            </td>
                                            <td>{{ $notif->message }}</td>
                                            <td>{{ $notif->created_at->format('d M Y H:i') }}</td>
                                            <td>
                                                @unless ($notif->is_read)
                                                    <button type="button" class="btn btn-sm btn-link p-0" data-mark-read="{{ $notif->id }}">Tandai dibaca</button>
                                                @endunless
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">{{ $notifications->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var token = '{{ csrf_token() }}';
    var readAll = document.getElementById('notif-page-read-all');

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-mark-read]');
        if (!btn) return;
        e.preventDefault();
        fetch('/notifications/' + btn.getAttribute('data-mark-read') + '/read', {
            method: 'PUT',
            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
        }).then(function (r) { return r.json(); }).then(function () {
            window.location.reload();
        });
    });

    if (readAll) {
        readAll.addEventListener('click', function (e) {
            e.preventDefault();
            fetch('{{ route('notifications.read-all') }}', {
                method: 'PUT',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
            }).then(function (r) { return r.json(); }).then(function () {
                window.location.reload();
            });
        });
    }
})();
</script>
@endpush
