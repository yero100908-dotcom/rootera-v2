<!-- Hub Kawasan Terpopuler -->
<section class="bg-white py-16 px-4 sm:px-6 border-t border-slate-200">
    <div class="max-w-7xl mx-auto">
        <h3 class="text-slate-900 text-2xl font-extrabold mb-2 font-['Plus_Jakarta_Sans',sans-serif]">Hotspot Kawasan {{ $city->province->name ?? $city->name }} Terpopuler</h3>
        <p class="text-slate-600 text-sm mb-6">Pintasan ke pusat pemukiman residensial &amp; kawasan bisnis di {{ $city->province->name ?? $city->name }}:</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            @if(isset($siblingDistricts) && $siblingDistricts->isNotEmpty())
                @foreach($siblingDistricts->take(8) as $sd)
                    <a href="{{ url('/jasa-saluran-mampet/' . $city->slug . '/' . $sd->slug) }}" class="spoke-link">{{ $sd->name }}</a>
                @endforeach
            @elseif(isset($siblingCities) && $siblingCities->isNotEmpty())
                @foreach($siblingCities->take(8) as $sc)
                    <a href="{{ url('/jasa-saluran-mampet/' . $sc->slug) }}" class="spoke-link">{{ $sc->name }}</a>
                @endforeach
            @else
                <a href="{{ url('/jasa-saluran-mampet/jakarta-utara/pantai-indah-kapuk-pik') }}" class="spoke-link">PIK Pantai Indah Kapuk</a>
                <a href="{{ url('/jasa-saluran-mampet/tangerang-selatan/pondok-aren-bintaro-jaya') }}" class="spoke-link">Bintaro Jaya Tangsel</a>
                <a href="{{ url('/jasa-saluran-mampet/tangerang-selatan/serpong-bsd-city') }}" class="spoke-link">BSD City Serpong</a>
                <a href="{{ url('/jasa-saluran-mampet/kabupaten-bogor/sentul-city') }}" class="spoke-link">Sentul City Bogor</a>
                <a href="{{ url('/jasa-saluran-mampet/bandar-lampung') }}" class="spoke-link">Kota Bandar Lampung</a>
                <a href="{{ url('/jasa-saluran-mampet/metro') }}" class="spoke-link">Kota Metro Lampung</a>
                <a href="{{ url('/jasa-saluran-mampet/kabupaten-lampung-selatan') }}" class="spoke-link">Lampung Selatan</a>
                <a href="{{ url('/jasa-saluran-mampet/kabupaten-pringsewu') }}" class="spoke-link">Kab. Pringsewu</a>
                <a href="{{ url('/jasa-saluran-mampet/kabupaten-lampung-tengah') }}" class="spoke-link">Lampung Tengah</a>
                <a href="{{ route('area.region', 'lampung') }}" class="spoke-link">Provinsi Lampung (15 Kota/Kab)</a>
                <a href="{{ url('/jasa-saluran-mampet/palembang') }}" class="spoke-link">Kota Palembang (18 Kec)</a>
                <a href="{{ url('/jasa-saluran-mampet/banyuasin') }}" class="spoke-link">Kab. Banyuasin (Sumsel)</a>
                <a href="{{ url('/jasa-saluran-mampet/ogan-ilir') }}" class="spoke-link">Kab. Ogan Ilir (Sumsel)</a>
                <a href="{{ route('area.region', 'sumatera-selatan') }}" class="spoke-link">Sumatera Selatan (Palembang Raya)</a>
            @endif
        </div>
    </div>
</section>
