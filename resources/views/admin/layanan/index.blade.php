@extends('layouts.admin')

@section('title', 'Manajemen Layanan - Admin SILAPAN')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Manajemen Layanan</h3>
    <a href="{{ route('admin.layanan.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="40"></th>
                        <th>Nama Layanan</th>
                        <th>Bidang</th>
                        <th>Status</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="sortable-layanan">
                    @forelse($layanans as $index => $layanan)
                    <tr data-id="{{ $layanan->id }}">
                        <td class="text-center"><i class="bi bi-grip-vertical text-muted cursor-move handle fs-5"></i></td>
                        <td class="fw-medium">
                            {{ $layanan->nama_layanan }}
                        </td>
                        <td><span class="badge badge-bidang">{{ $layanan->bidang->nama_bidang }}</span></td>
                        <td>
                            @if($layanan->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.layanan.edit', $layanan->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.layanan.destroy', $layanan->id) }}" method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data layanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

@push('styles')
<style>
    .handle { cursor: grab; }
    .handle:active { cursor: grabbing; }
    .sortable-ghost { opacity: 0.4; background-color: #e9ecef !important; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var el = document.getElementById('sortable-layanan');
        if (el) {
            Sortable.create(el, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                handle: '.handle', // Hanya bisa drag di bagian handle
                filter: 'button, a, input, select, textarea', // Prevent dragging when clicking action buttons
                preventOnFilter: false,
                onEnd: function (evt) {
                    var order = [];
                    el.querySelectorAll('tr').forEach(function(row) {
                        if(row.getAttribute('data-id')) {
                            order.push(row.getAttribute('data-id'));
                        }
                    });
                    
                    if(order.length > 0) {
                        fetch('{{ route("admin.layanan.reorder") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ order: order })
                        });
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
