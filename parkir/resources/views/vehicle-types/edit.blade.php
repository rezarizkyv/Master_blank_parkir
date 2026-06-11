@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body p-4 p-md-5">
                <div class="mb-4">
                    <h4 class="m-0" style="color: #cb0c9f; font-weight: 700;">Vehicle Type <span class="text-muted" style="font-weight: 500; font-size: 16px;">Edit Form</span></h4>
                </div>
                
                <form action="{{ route('vehicle-types.update', $vehicleType->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="jenis" class="form-label" style="font-size: 14px; font-weight: 600; color: #344767;">Vehicle Type</label>
                        <select name="jenis" id="jenis" class="form-select @error('jenis') is-invalid @enderror" style="border-radius: 8px; padding: 10px 15px;" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="motorcycle" {{ old('jenis', $vehicleType->jenis) == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                            <option value="car" {{ old('jenis', $vehicleType->jenis) == 'car' ? 'selected' : '' }}>Car</option>
                            <option value="other" {{ old('jenis', $vehicleType->jenis) == 'other' ? 'selected' : '' }}>Truck/Bus/Other</option>
                        </select>
                        @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="permenit_pertama" class="form-label" style="font-size: 14px; font-weight: 600; color: #344767;">First Hour Charges</label>
                        <input type="number" class="form-control @error('permenit_pertama') is-invalid @enderror" style="border-radius: 8px; padding: 10px 15px;" id="permenit_pertama" name="permenit_pertama" value="{{ old('permenit_pertama', $vehicleType->permenit_pertama) }}" placeholder="2000" min="0" required>
                        @error('permenit_pertama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="permenit_berikutnya" class="form-label" style="font-size: 14px; font-weight: 600; color: #344767;">Next Hourly Charges</label>
                        <input type="number" class="form-control @error('permenit_berikutnya') is-invalid @enderror" style="border-radius: 8px; padding: 10px 15px;" id="permenit_berikutnya" name="permenit_berikutnya" value="{{ old('permenit_berikutnya', $vehicleType->permenit_berikutnya) }}" placeholder="1000" min="0" required>
                        @error('permenit_berikutnya')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="max_perhari" class="form-label" style="font-size: 14px; font-weight: 600; color: #344767;">Max Cost Per Day</label>
                        <input type="number" class="form-control @error('max_perhari') is-invalid @enderror" style="border-radius: 8px; padding: 10px 15px;" id="max_perhari" name="max_perhari" value="{{ old('max_perhari', $vehicleType->max_perhari) }}" placeholder="10000" min="0" required>
                        @error('max_perhari')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mt-4">
                        <div class="col-6 pe-2">
                            <a href="{{ route('vehicle-types.index') }}" class="btn w-100" style="background-color: #1e1e2d; color: #fff; border-radius: 8px; font-weight: 600; padding: 12px;">CANCEL</a>
                        </div>
                        <div class="col-6 ps-2">
                            <button type="submit" class="btn w-100 text-white" style="background: linear-gradient(135deg, #e100ff 0%, #7f00ff 100%); border-radius: 8px; font-weight: 600; padding: 12px; border: none;">
                                UPDATE VEHICLE TYPE
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
