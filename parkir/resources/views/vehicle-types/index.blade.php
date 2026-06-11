@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-custom-header">
                <div>
                    <h5 class="m-0 font-weight-bold text-dark"><i class="fa-solid fa-car-side text-primary me-2"></i>Vehicle Types & Rates</h5>
                    <p class="text-muted small m-0 mt-1">Kelola jenis kendaraan beserta biaya tarif parkir per jam dan batas harian</p>
                </div>
                <a href="{{ route('vehicle-types.create') }}" class="btn btn-premium btn-sm">
                    <i class="fa-solid fa-plus me-1"></i> Add Vehicle Type
                </a>
            </div>
            <div class="card-custom-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Tarif Menit Pertama</th>
                                <th>Tarif Menit Berikutnya</th>
                                <th>Tarif Max Perhari</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicleTypes as $index => $type)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ ucfirst($type->jenis) }}</strong></td>
                                    <td><span class="text-success font-weight-bold">Rp {{ number_format($type->permenit_pertama, 0, ',', '.') }}</span></td>
                                    <td><span class="text-success font-weight-bold">Rp {{ number_format($type->permenit_berikutnya, 0, ',', '.') }}</span></td>
                                    <td><span class="text-danger font-weight-bold">Rp {{ number_format($type->max_perhari, 0, ',', '.') }}</span></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <form action="{{ route('vehicle-types.destroy', $type->id) }}" method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill btn-delete">
                                                    <i class="fa-solid fa-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No vehicle types found. Click "Add Vehicle Type" to create one.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.delete-form').on('submit', function(e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data tipe kendaraan ini akan dihapus permanen beserta semua data transaksi terkait!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
