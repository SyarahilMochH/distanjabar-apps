<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold text-dark mb-0">
            {{ __('Admin Dashboard - Kelola Data Pertanian') }}
        </h2>
    </x-slot>

    <div class="py-5">
        <div class="container">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="fw-bold text-uppercase text-secondary mb-0">
                        Data Sebaran per Kabupaten/Kota
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary small fw-bold text-uppercase">
                                <tr>
                                    <th class="px-4 py-3 border-0">Kabupaten/Kota</th>
                                    <th class="px-4 py-3 border-0 text-end">Luas Sawah (Ha)</th>
                                    <th class="px-4 py-3 border-0 text-end">Penyuluh</th>
                                    <th class="px-4 py-3 border-0 text-end">POPT</th>
                                    <th class="px-4 py-3 border-0 text-end">PBT</th>
                                    <th class="px-4 py-3 border-0 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                @if(isset($regencies))
                                    @foreach($regencies as $regency)
                                        <tr>
                                            <td class="px-4 py-3 fw-bold text-dark">{{ $regency->name }}</td>
                                            <td class="px-4 py-3 text-end">{{ number_format($regency->sawah_area) }}</td>
                                            <td class="px-4 py-3 text-end">{{ $regency->penyuluh_count }}</td>
                                            <td class="px-4 py-3 text-end">{{ $regency->popt_count }}</td>
                                            <td class="px-4 py-3 text-end">{{ $regency->pbt_count }}</td>
                                            <td class="px-4 py-3 text-center">
                                                <button class="btn btn-sm btn-outline-primary shadow-sm rounded-pill px-3">Edit</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Data tidak tersedia</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>