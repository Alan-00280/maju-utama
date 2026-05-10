@extends('layouts.form')

@section('db-page-title', 'Kunjungan Toko')
@section('icon-page')
    <i class="fa-solid fa-store"></i>
@endsection

@section('vite')
    @vite(['resources/js/app.js'])
@endsection

@section('breadcrumb')
    <x-ui.breadcrumb-item>Kunjungan Toko</x-ui.breadcrumb-item>
@endsection

@section('content')
    <div class="container mt-1" style="padding-left:0">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Lokasi Toko</h5>
            </div>
            <div class="card-body">
                <h6 class="mb-3 fw-bold border-bottom pb-2">Input titik awal</h6>
                <form action="{{ route('post-lokasi-toko') }}" method="POST" id="form-lokasi">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_toko" class="form-label">Nama Toko</label>
                        <input type="text" class="form-control" id="nama_toko" name="nama_toko" placeholder="Masukkan nama toko" required>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="latitude" class="form-label">Latitude</label>
                            <input type="text" class="form-control" id="latitude" name="latitude" placeholder="___________" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="longitude" class="form-label">Longitude</label>
                            <input type="text" class="form-control" id="longitude" name="longitude" placeholder="___________" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="accuracy" class="form-label">Accuracy</label>
                            <input type="text" class="form-control" id="accuracy" name="accuracy" placeholder="___________" required>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button" class="btn btn-info text-white" id="btn-geoloc">
                            <i class="fa-solid fa-location-crosshairs me-1"></i> Geoloc
                        </button>
                        <button type="submit" class="btn btn-primary" id="btn-submit">
                            <i class="fa-solid fa-save me-1"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

{{-- CDNs --}}
@push('script')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.full.min.js" integrity="sha512-RtZU3AyMVArmHLiW0suEZ9McadTdegwbgtiQl5Qqo9kunkVg1ofwueXD8/8wv3Af8jkME3DDe3yLfR8HSJfT2g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endpush

{{-- scripts --}}
@push('script')
    <script>
        const accr = 45

        $(document).ready(function () {
            // Geoloc button animation and logic
            $('#btn-geoloc').click(async function() {
                let btn = $(this);
                let originalHtml = btn.html();
                
                btn.html('<i class="fa-solid fa-spinner fa-spin-pulse me-1"></i> Mendapatkan lokasi...');
                btn.prop('disabled', true);

                try {
                    const pos = await getAccuratePosition(accr)
                    $('#latitude').val(pos.coords.latitude);
                    $('#longitude').val(pos.coords.longitude);
                    $('#accuracy').val(pos.coords.accuracy);

                    btn.html('<i class="fa-solid fa-check me-1"></i> Berhasil');
                    btn.removeClass('btn-info').addClass('btn-success');
                    
                    setTimeout(() => {
                        btn.html(originalHtml);
                        btn.removeClass('btn-success').addClass('btn-info');
                        btn.prop('disabled', false);
                    }, 2000);
                } catch (error) {
                    Swal.fire('Error', 'Gagal mendapatkan lokasi: ' + error.message, 'error');
                    btn.html(originalHtml);
                    btn.prop('disabled', false);
                }
            });
        });

    </script>
@endpush

{{-- Page Style --}}
@push('page_style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush