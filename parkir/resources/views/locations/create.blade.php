@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card card-custom">
            <div class="card-custom-header">
                <div>
                    <h5 class="m-0 font-weight-bold text-dark"><i class="fa-solid fa-plus text-primary me-2"></i>Add Location</h5>
                    <p class="text-muted small m-0 mt-1">Buat lokasi gedung baru beserta pengaturan kapasitas masing-masing kendaraan</p>
                </div>
                <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                </a>
            </div>
            <div class="card-custom-body">
                <form action="{{ route('locations.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="location_name" class="form-label form-label-custom">Location Name</label>
                        <input type="text" class="form-control form-control-custom @error('location_name') is-invalid @enderror" id="location_name" name="location_name" value="{{ old('location_name') }}" placeholder="Contoh: Gedung A" required>
                        @error('location_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="max_motorcycle" class="form-label form-label-custom">Maximum Motorcycle</label>
                            <input type="number" class="form-control form-control-custom @error('max_motorcycle') is-invalid @enderror" id="max_motorcycle" name="max_motorcycle" value="{{ old('max_motorcycle', 3) }}" min="0" required>
                            @error('max_motorcycle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="max_car" class="form-label form-label-custom">Maximum Car</label>
                            <input type="number" class="form-control form-control-custom @error('max_car') is-invalid @enderror" id="max_car" name="max_car" value="{{ old('max_car', 3) }}" min="0" required>
                            @error('max_car')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="max_other" class="form-label form-label-custom">Maximum Truck/Bus/Other</label>
                            <input type="number" class="form-control form-control-custom @error('max_other') is-invalid @enderror" id="max_other" name="max_other" value="{{ old('max_other', 3) }}" min="0" required>
                            @error('max_other')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ route('locations.index') }}" class="btn btn-dark px-4 me-2 rounded-pill">CANCEL</a>
                        <button type="submit" class="btn px-4 rounded-pill text-white" style="background: linear-gradient(135deg, #cb0c9f 0%, #2057b6 100%);">
                            SAVE LOCATION
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
