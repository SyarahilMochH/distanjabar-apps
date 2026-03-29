<x-app-layout>
    <div class="py-4 py-md-5">
        <div class="container">
            <!-- Breadcrumbs / Top Bar -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">
                        Dashboard Pertanian Jawa Barat
                    </h1>
                    <p class="text-secondary mb-0 small">
                        Pusat Informasi & Statistik Pertanian Provinsi Jawa Barat
                    </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-2 d-flex align-items-center">
                        <span class="spinner-grow spinner-grow-sm text-success me-2" role="status" aria-hidden="true" style="width: 8px; height: 8px;"></span>
                        Sistem Online
                    </span>
                    <button class="btn btn-primary shadow-sm fw-semibold px-4 text-white">
                        <i class="bi bi-download me-2"></i> Download Laporan
                    </button>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="row g-4 mb-5">
                <!-- Sawah -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden position-relative hover-card">
                        <div class="position-absolute opacity-10" style="top: -10px; right: -10px;">
                            <i class="bi bi-layers-fill text-success" style="font-size: 5rem;"></i>
                        </div>
                        <div class="card-body p-4 position-relative z-1">
                            <p class="text-secondary small fw-medium mb-1">Luas Sawah</p>
                            <h3 class="fw-bold text-success mb-2">
                                {{ isset($stats) ? number_format($stats['total_sawah']) : 0 }} <span class="fs-6 text-muted fw-normal">Ha</span>
                            </h3>
                            <div class="d-flex align-items-center text-success small fw-medium">
                                <i class="bi bi-arrow-up-right me-1"></i>
                                <span>3.2% vs bulan lalu</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Penyuluh -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden position-relative hover-card">
                        <div class="position-absolute opacity-10" style="top: -10px; right: -10px;">
                            <i class="bi bi-people-fill text-primary" style="font-size: 5rem;"></i>
                        </div>
                        <div class="card-body p-4 position-relative z-1">
                            <p class="text-secondary small fw-medium mb-1">Penyuluh Pertanian</p>
                            <h3 class="fw-bold text-primary mb-2">
                                {{ isset($stats) ? number_format($stats['total_penyuluh']) : 0 }}
                            </h3>
                            <div class="d-flex align-items-center text-primary small fw-medium">
                                <span>Aktif di 27 Kab/Kota</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pupuk -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden position-relative hover-card">
                        <div class="position-absolute opacity-10" style="top: -10px; right: -10px;">
                            <i class="bi bi-box-seam-fill text-warning" style="font-size: 5rem;"></i>
                        </div>
                        <div class="card-body p-4 position-relative z-1">
                            <p class="text-secondary small fw-medium mb-1">Pupuk Subsidi</p>
                            <h3 class="fw-bold text-warning mb-2">
                                {{ isset($stats) ? number_format($stats['total_pupuk']) : 0 }} <span class="fs-6 text-muted fw-normal">Ton</span>
                            </h3>
                            <div class="mt-2">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 65%;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Irigasi -->
                <div class="col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden position-relative hover-card">
                        <div class="position-absolute opacity-10" style="top: -10px; right: -10px;">
                            <i class="bi bi-droplet-fill text-info" style="font-size: 5rem;"></i>
                        </div>
                        <div class="card-body p-4 position-relative z-1">
                            <p class="text-secondary small fw-medium mb-1">Saluran Irigasi</p>
                            <h3 class="fw-bold text-info mb-2">
                                {{ isset($stats) ? number_format($stats['total_irigasi']) : 0 }}
                            </h3>
                            <div class="d-flex align-items-center text-info small fw-medium">
                                <span>Pemantauan Real-time</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Interactive Map Section -->
            <div class="row g-4 mb-5">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="card-header bg-white border-bottom-0 py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                            <div class="mb-3 mb-md-0">
                                <h5 class="fw-bold text-dark mb-0">Peta Interaktif Pertanian</h5>
                                <p class="text-secondary small mb-0">Visualisasi data per wilayah Jawa Barat</p>
                            </div>
                            <div class="nav nav-pills bg-light p-1 rounded-3" role="tablist">
                                <button onclick="updateMap('sawah')" class="nav-link map-tab py-1 px-3 fs-6 active" id="tab-sawah" data-bs-toggle="pill" type="button" role="tab" aria-selected="true">Sawah</button>
                                <button onclick="updateMap('penyuluh')" class="nav-link map-tab py-1 px-3 fs-6" id="tab-penyuluh" data-bs-toggle="pill" type="button" role="tab" aria-selected="false">Penyuluh</button>
                                <button onclick="updateMap('popt')" class="nav-link map-tab py-1 px-3 fs-6" id="tab-popt" data-bs-toggle="pill" type="button" role="tab" aria-selected="false">POPT</button>
                                <button onclick="updateMap('pbt')" class="nav-link map-tab py-1 px-3 fs-6" id="tab-pbt" data-bs-toggle="pill" type="button" role="tab" aria-selected="false">PBT</button>
                            </div>
                        </div>
                        <div class="card-body p-0 position-relative border-top">
                            <div id="map" style="height: 500px; width: 100%; z-index: 1;"></div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar SSO & Charts -->
                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-4 h-100">
                        <!-- SSO Section -->
                        <div class="card border-0 shadow-lg rounded-4 text-white position-relative overflow-hidden" style="background-color: #312e81;">
                            <div class="position-absolute bg-white rounded-circle opacity-10" style="width: 150px; height: 150px; bottom: -50px; right: -50px; filter: blur(20px);"></div>
                            <div class="position-absolute bg-primary rounded-circle opacity-10" style="width: 150px; height: 150px; top: -50px; left: -50px; filter: blur(20px);"></div>
                            
                            <div class="card-body p-4 position-relative z-1">
                                <h5 class="fw-bold mb-3">SSO Portal Pertanian</h5>
                                <p class="small text-white-50 mb-4 lh-lg">Login sekali untuk mengakses seluruh aplikasi ekosistem pertanian Jawa Barat.</p>

                                <div class="row g-2 mb-4">
                                    <div class="col-6">
                                        <a href="#" class="text-decoration-none text-white d-block p-2 rounded-3 border border-light border-opacity-10 text-center sso-link" style="background: rgba(255,255,255,0.05);">
                                            <div class="bg-white bg-opacity-10 rounded d-flex align-items-center justify-content-center mx-auto mb-2 sso-icon" style="width: 40px; height: 40px;">
                                                <i class="bi bi-file-earmark-text"></i>
                                            </div>
                                            <span style="font-size: 0.75rem;" class="fw-medium">Si-Lapor</span>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="text-decoration-none text-white d-block p-2 rounded-3 border border-light border-opacity-10 text-center sso-link" style="background: rgba(255,255,255,0.05);">
                                            <div class="bg-white bg-opacity-10 rounded d-flex align-items-center justify-content-center mx-auto mb-2 sso-icon" style="width: 40px; height: 40px;">
                                                <i class="bi bi-globe"></i>
                                            </div>
                                            <span style="font-size: 0.75rem;" class="fw-medium">SIPP Jabar</span>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="text-decoration-none text-white d-block p-2 rounded-3 border border-light border-opacity-10 text-center sso-link" style="background: rgba(255,255,255,0.05);">
                                            <div class="bg-white bg-opacity-10 rounded d-flex align-items-center justify-content-center mx-auto mb-2 sso-icon" style="width: 40px; height: 40px;">
                                                <i class="bi bi-box-seam"></i>
                                            </div>
                                            <span style="font-size: 0.75rem;" class="fw-medium">E-Pupuk</span>
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="text-decoration-none text-white d-block p-2 rounded-3 border border-light border-opacity-10 text-center sso-link" style="background: rgba(255,255,255,0.05);">
                                            <div class="bg-white bg-opacity-10 rounded d-flex align-items-center justify-content-center mx-auto mb-2 sso-icon" style="width: 40px; height: 40px;">
                                                <i class="bi bi-people"></i>
                                            </div>
                                            <span style="font-size: 0.75rem;" class="fw-medium">SIMLUH</span>
                                        </a>
                                    </div>
                                </div>

                                <button class="btn btn-light w-100 py-2 fw-bold text-primary">
                                    Masuk ke Ekosistem
                                </button>
                            </div>
                        </div>

                        <!-- Area Chart -->
                        <div class="card border-0 shadow-sm rounded-4 flex-grow-1">
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold text-dark mb-3">Trend Produksi</h5>
                                <div class="flex-grow-1 position-relative" style="min-height: 200px;">
                                    <canvas id="prodChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Regional Data Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold text-dark mb-0">Rincian Data Kab/Kota</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small text-uppercase">
                            <tr>
                                <th class="px-4 py-3 border-0">Wilayah</th>
                                <th class="px-4 py-3 border-0 text-end">Luas Sawah</th>
                                <th class="px-4 py-3 border-0 text-end">Penyuluh</th>
                                <th class="px-4 py-3 border-0 text-end">Pupuk (Ton)</th>
                                <th class="px-4 py-3 border-0 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @if(isset($regencies))
                                @foreach($regencies->take(8) as $regency)
                                    <tr>
                                        <td class="px-4 py-3 fw-bold text-dark">{{ $regency->name }}</td>
                                        <td class="px-4 py-3 text-end">{{ number_format($regency->sawah_area) }}</td>
                                        <td class="px-4 py-3 text-end">{{ $regency->penyuluh_count }}</td>
                                        <td class="px-4 py-3 text-end">{{ number_format($regency->fertilizer_amount) }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1" style="font-size: 0.7rem;">OPTIMAL</span>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Data tidak tersedia</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .sso-link {
            transition: background 0.3s ease;
        }
        .sso-link:hover {
            background: rgba(255,255,255,0.15) !important;
        }
        .sso-link:hover .sso-icon {
            transform: scale(1.1);
        }
        .sso-icon {
            transition: transform 0.3s ease;
        }
    </style>

    <!-- Map Script -->
    <script>
        const regencyData = @json($regencies ?? []);
        
        document.addEventListener('DOMContentLoaded', function() {
            let mapContainer = document.getElementById('map');
            if(mapContainer && regencyData.length > 0) {
                let map = L.map('map').setView([-6.9175, 107.6191], 8);

                L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                let layers = L.layerGroup().addTo(map);

                window.updateMap = function(type) {
                    layers.clearLayers();

                    document.querySelectorAll('.map-tab').forEach(t => t.classList.remove('active'));
                    document.getElementById('tab-' + type).classList.add('active');

                    regencyData.forEach(reg => {
                        const lat = -6.5 + (Math.random() - 0.5) * 1.5;
                        const lng = 107.5 + (Math.random() - 0.5) * 2;

                        let val, color, label;
                        if (type === 'sawah') { val = reg.sawah_area / 500; color = '#198754'; label = 'Luas Sawah: ' + reg.sawah_area + ' Ha'; }
                        else if (type === 'penyuluh') { val = reg.penyuluh_count * 2; color = '#0d6efd'; label = 'Penyuluh: ' + reg.penyuluh_count; }
                        else if (type === 'popt') { val = reg.popt_count * 5; color = '#ffc107'; label = 'POPT: ' + reg.popt_count; }
                        else if (type === 'pbt') { val = reg.pbt_count * 5; color = '#dc3545'; label = 'PBT: ' + reg.pbt_count; }

                        L.circle([lat, lng], {
                            color: color,
                            fillColor: color,
                            fillOpacity: 0.5,
                            radius: val * 10
                        }).addTo(layers).bindPopup(`<b>${reg.name}</b><br>${label}`);
                    });
                }

                // Initialize Map
                setTimeout(() => {
                    updateMap('sawah');
                }, 500);
            }

            // Initialize Chart
            const chartCanvas = document.getElementById('prodChart');
            if(chartCanvas) {
                const ctx = chartCanvas.getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Produksi Padi (Ton)',
                            data: [12000, 19000, 3000, 5000, 2000, 3000],
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false } },
                            y: { grid: { borderDash: [5, 5] } }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>