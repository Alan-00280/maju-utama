@extends('layouts.app')

@section('db-page-title', 'Kunjungan Toko')
@section('icon-page')
    <i class="fa-solid fa-map-location-dot"></i>
@endsection

@section('vite')
    @vite(['resources/js/scan_location_market.js', 'resources/js/app.js'])
@endsection

@section('breadcrumb')
    <x-ui.breadcrumb-item>Kunjungan Toko</x-ui.breadcrumb-item>
@endsection

@section('content')
    <div class="container mt-1" style="padding-left:0">

        <button class="btn btn-primary mb-3" id="btn-camera-toggle">Open Scanner</button>
        <div style="width: 100%; mb-3">
            <div class="scanner-wrapper" style="margin: auto">
                <div id="reader" width="100px"></div>
            </div>
        </div>

        <div class="card shadow mb-4 mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Kunjungan Toko</h5>
            </div>

            <div class="card-body">
                <form action="" method="POST" id="form-lokasi">
                    @csrf

                    <div class="row mb-3">
                        <label for="nama_toko" class="form-label fw-bold">Informasi Toko (scan untuk mengisi)</label>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" id="nama_toko" name="nama_toko" placeholder="___________"
                                readonly>
                            <span class="small">Nama Toko</span>
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" id="lat_toko" name="lat_toko"
                                placeholder="___________" readonly>
                            <span class="small">Latitude Toko</span>
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" id="long_toko" name="namalong_toko_toko"
                                placeholder="___________" readonly>
                            <span class="small">Longitude Toko</span>
                        </div>
                    </div>

                    <div class="row">
                        <label for="nama_toko" class="form-label fw-bold">Informasi Anda</label>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" id="latitude" name="latitude" placeholder="___________"
                                readonly>
                            <label for="latitude" class="form-label small">Latitude Anda</label>
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" id="longitude" name="longitude"
                                placeholder="___________" readonly>
                            <label for="longitude" class="form-label small">Longitude Anda</label>
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" id="accuracy" name="accuracy" placeholder="___________"
                                readonly>
                            <label for="accuracy" class="form-label small">Accuracy Anda</label>
                        </div>
                    </div>

                    <div id="status-box">

                    </div>

                </form>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button class="btn btn-primary" id="btn-get-loc">
                        <i class="fa-solid fa-location-crosshairs"></i></i> Ambil Lokasi
                    </button>
                </div>

            </div>
        </div>



    </div>
@endsection

{{-- CDNs --}}
@push('script')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.full.min.js"
        integrity="sha512-RtZU3AyMVArmHLiW0suEZ9McadTdegwbgtiQl5Qqo9kunkVg1ofwueXD8/8wv3Af8jkME3DDe3yLfR8HSJfT2g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endpush

{{-- scripts --}}
@push('script')
    <script>
        
    </script>
@endpush

{{-- Page Style --}}
@push('page_style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"
        integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .scanner-wrapper {
            width: 40%;
        }

        @media (max-width: 768px) {
            .scanner-wrapper {
                width: 85%;
            }
        }
    </style>
@endpush