<footer class="footer-custom mt-auto">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="text-white mb-3" style="font-family: 'Poppins', sans-serif;"><i class="bi bi-shield-check text-warning me-2"></i>DKPP Banyumas</h5>
                <p class="mb-1">Jl. Jend. Gatot Soebroto No. 108</p>
                <p>Purwokerto, Kode Pos 53116</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="fs-5"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="fs-5"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="text-white mb-3">Tautan Cepat</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('beranda') }}"><i class="bi bi-chevron-right me-1" style="font-size: 10px;"></i> Beranda</a></li>
                    <li class="mb-2"><a href="{{ route('layanan') }}"><i class="bi bi-chevron-right me-1" style="font-size: 10px;"></i> Layanan</a></li>
                    <li class="mb-2"><a href="{{ route('kontak') }}"><i class="bi bi-chevron-right me-1" style="font-size: 10px;"></i> Kontak</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="text-white mb-3">Kontak Singkat</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-telephone me-2 text-warning"></i> (0281) 636149</li>
                    <li class="mb-2"><i class="bi bi-whatsapp me-2 text-warning"></i> 0851-7170-6211</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2 text-warning"></i> dkpp@banyumaskab.go.id</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="copyright-bar text-center">
        <div class="container">
            &copy; {{ date('Y') }} Dinas Ketahanan Pangan dan Perikanan Kabupaten Banyumas. All rights reserved.
        </div>
    </div>
</footer>
