@extends('layouts.app')

@section('db-page-title', 'Daftar Lokasi Toko')
@section('icon-page')
    <i class="fa-solid fa-store"></i>
@endsection

@section('breadcrumb')
    <x-ui.breadcrumb-item>Daftar Toko</x-ui.breadcrumb-item>
@endsection

@section('content')
    <div class="container mt-1" style="padding-left:0">

        @if (session('user_id_role') == 1)
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('add-lokasi-toko') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i>
                Tambahkan Lokasi Toko
            </a>
        </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Daftar Lokasi Toko</h5>
            </div>

            <div class="card-body table-responsive">
                <table id="kunjungan-toko" class="table table-bordered table-striped table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" width="50">Barcode</th>
                            <th scope="col">Nama Toko</th>
                            <th scope="col">Latitude</th>
                            <th scope="col">Longitude</th>
                            <th scope="col">Accuracy</th>
                            @if (session('user_id_role') == 1)
                            <th scope="col">Barcode</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lokasi_toko as $toko)
                            <tr>
                                <td>{{ data_get($toko, 'barcode') }}</td>
                                <td>{{ data_get($toko, 'nama_toko') }}</td>
                                <td>{{ data_get($toko, 'latitude') }}</td>
                                <td>{{ data_get($toko, 'longitude') }}</td>
                                <td>{{ data_get($toko, 'accuracy') }}</td>
                                @if (session('user_id_role') == 1)
                                <td>
                                    <form action="{{ route('print-barcode-lokasi-toko') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="barcode_id" value="{{ data_get($toko, 'barcode') }}">

                                        <button class="btn btn-sm btn-secondary"
                                            {{-- onclick="alert('Fitur cetak sedang dalam pengembangan (Barcode: {{ data_get($toko, 'barcode') }})')" --}}> 
                                            <i class="fa-solid fa-print"></i> Cetak
                                        </button>
                                    </form>
                                    {{-- <button class="btn btn-sm btn-secondary mt-1"> 
                                        <i class="fa-solid fa-eye"></i> Preview
                                    </button> --}}
                                </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data lokasi toko.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

{{-- CDNs --}}
@push('script')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.full.min.js"
        integrity="sha512-RtZU3AyMVArmHLiW0suEZ9McadTdegwbgtiQl5Qqo9kunkVg1ofwueXD8/8wv3Af8jkME3DDe3yLfR8HSJfT2g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endpush

{{-- scripts --}}
@push('script')
    <script>

        $(document).ready(function () {
            $('#kunjungan-toko').DataTable({
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50],
                ordering: true,
                searching: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                }
            });
        });

    </script>
@endpush

{{-- Page Style --}}
@push('page_style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"
        integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.min.css" />
@endpush