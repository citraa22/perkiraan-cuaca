
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perkiraan Cuaca - Weather App</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #1e293b;
            padding: 35px 18px;
            line-height: 1.6;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        /* HEADER */

        header {
            margin-bottom: 30px;
        }

        header h1 {
            font-size: 34px;
            font-weight: 750;
            letter-spacing: -1px;
            color: #172554;
            margin-bottom: 7px;
        }

        header p {
            color: #64748b;
            font-size: 16px;
        }

        /* KOTAK PENCARIAN */

        .search-box {
            background: white;
            padding: 28px;
            border: 1px solid #e8edf5;
            border-radius: 18px;
            margin-bottom: 22px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 10px;
            color: #1e293b;
        }

        input {
            width: 100%;
            padding: 15px 17px;
            border: 1px solid #dbe3ef;
            border-radius: 11px;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
        }

        /* HASIL PENCARIAN */

        .suggestions {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-top: 8px;
            margin-bottom: 12px;
            overflow-y: auto;
            max-height: 280px;
            display: none;
            background: white;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        .suggestion-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 13px 16px;
            background: white;
            color: #1e293b;
            text-align: left;
            border: none;
            border-bottom: 1px solid #f1f5f9;
            border-radius: 0;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.2s;
        }

        .suggestion-item:hover {
            background: #eff6ff;
        }

        .suggestion-item:last-child {
            border-bottom: none;
        }

        .suggestion-name {
            font-weight: 600;
        }

        .suggestion-type {
            color: #64748b;
            font-size: 12px;
            white-space: nowrap;
            background: #f1f5f9;
            padding: 4px 9px;
            border-radius: 20px;
        }

        .empty-result {
            padding: 16px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        /* WILAYAH TERPILIH */

        #selected-area {
            color: #15803d;
            font-size: 14px;
            font-weight: 600;
            margin: 12px 0;
        }

        /* TOMBOL */

        .search-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 11px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .search-button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .search-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* STATUS */

        #status {
            margin: 18px 0;
            color: #64748b;
            font-size: 14px;
        }

        /* KARTU HASIL */

        .weather-card {
            background: white;
            padding: 28px;
            border: 1px solid #e8edf5;
            border-radius: 18px;
            margin-bottom: 20px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
        }

        .location {
            margin-bottom: 20px;
        }

        .location h2 {
            font-size: 27px;
            color: #172554;
            margin-bottom: 4px;
        }

        .location p {
            color: #64748b;
            font-size: 15px;
        }

        /* REKOMENDASI */

        .recommendation {
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 25px;
            border: 1px solid;
        }

        .recommendation h3 {
            font-size: 20px;
            margin-bottom: 9px;
        }

        .recommendation p {
            line-height: 1.8;
            white-space: pre-line;
        }

        .recommendation.good {
            background: #f0fdf4;
            border-color: #86efac;
            color: #166534;
        }

        .recommendation.caution {
            background: #fffbeb;
            border-color: #fcd34d;
            color: #92400e;
        }

        .recommendation.bad {
            background: #fef2f2;
            border-color: #fca5a5;
            color: #991b1b;
        }

        /* PERKIRAAN CUACA */

        .forecast-heading {
            font-size: 20px;
            margin-bottom: 16px;
            color: #1e293b;
        }

        .forecast-list {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .forecast-item {
            padding: 19px;
            background: #f8fafc;
            border: 1px solid #e5eaf2;
            border-radius: 14px;
            transition: 0.2s;
        }

        .forecast-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 18px rgba(15, 23, 42, 0.07);
        }

        .forecast-item h3 {
            font-size: 14px;
            color: #475569;
            margin-bottom: 12px;
        }

        .temperature {
            font-size: 29px;
            color: #2563eb;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .forecast-item p {
            font-size: 14px;
            color: #475569;
            margin-top: 7px;
            line-height: 1.5;
        }

        /* FOOTER */

        footer {
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
            margin-top: 28px;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .forecast-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 550px) {
            body {
                padding: 20px 12px;
            }

            header h1 {
                font-size: 27px;
            }

            .search-box,
            .weather-card {
                padding: 18px;
            }

            .forecast-list {
                grid-template-columns: 1fr;
            }

            .suggestion-item {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- HEADER -->

        <header>
            <h1>Perkiraan Cuaca</h1>
            <p>
                Cek kondisi cuaca sebelum menentukan tujuan perjalananmu.
            </p>
        </header>

        <!-- PENCARIAN WILAYAH -->

        <div class="search-box">

            <label for="area-search">
                Cari wilayah tujuan
            </label>

            <input
                type="text"
                id="area-search"
                placeholder="Contoh: Jawa Timur, Batu, Sukun, Surabaya..."
                autocomplete="off"
            >

            <input type="hidden" id="area-code">

            <div class="suggestions" id="suggestions"></div>

            <p id="selected-area"></p>

            <button
                class="search-button"
                id="weather-button"
                onclick="getWeather()"
            >
                Lihat Perkiraan Cuaca
            </button>

        </div>

        <!-- STATUS APLIKASI -->

        <p id="status">
            Ketik nama wilayah tujuan untuk mencari perkiraan cuaca.
        </p>

        <!-- HASIL PERKIRAAN CUACA -->

        <div class="weather-card" id="result" style="display: none;">

            <div class="location">
                <h2 id="location-name">-</h2>
                <p id="location-detail"></p>
            </div>

            <!-- REKOMENDASI PERJALANAN -->

            <div
                id="recommendation"
                class="recommendation"
                style="display: none;"
            >
                <h3 id="recommendation-title"></h3>
                <p id="recommendation-description"></p>
            </div>

            <!-- INFORMASI CUACA -->

            <h3 class="forecast-heading">
                Informasi Perkiraan Cuaca
            </h3>

            <div class="forecast-list" id="forecast-list"></div>

        </div>

        <!-- FOOTER -->

        <footer>
            Sumber data perkiraan cuaca: BMKG
        </footer>

    </div>

    <script>

        // =====================================
        // ELEMEN HTML
        // =====================================

        const searchInput = document.getElementById('area-search');
        const areaCode = document.getElementById('area-code');
        const suggestions = document.getElementById('suggestions');
        const selectedArea = document.getElementById('selected-area');
        const status = document.getElementById('status');

        let searchTimeout;
        let selectedPath = [];

        // Label tingkat wilayah

        const areaLabels = {
            province: 'Provinsi',
            regency: 'Kabupaten/Kota',
            district: 'Kecamatan',
            village: 'Desa/Kelurahan'
        };


        // =====================================
        // PENCARIAN WILAYAH
        // =====================================

        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            areaCode.value = '';
            selectedPath = [];

            selectedArea.textContent = '';
            suggestions.innerHTML = '';

            const keyword = this.value.trim();

            if (keyword.length < 2) {
                suggestions.style.display = 'none';
                status.textContent =
                    'Ketik minimal 2 karakter untuk mencari wilayah.';

                return;
            }

            status.textContent = 'Sedang mencari wilayah...';

            searchTimeout = setTimeout(() => {
                searchArea(keyword);
            }, 300);

        });


        // =====================================
        // MENCARI SEMUA TINGKAT WILAYAH
        // =====================================

        async function searchArea(keyword) {

            suggestions.style.display = 'block';

            suggestions.innerHTML =
                '<div class="empty-result">Memuat hasil pencarian...</div>';

            try {

                const response = await fetch(
                    '/api/areas/search?q=' +
                    encodeURIComponent(keyword)
                );

                const json = await response.json();

                if (!response.ok || !json.success) {
                    throw new Error(
                        json.message || 'Pencarian wilayah gagal.'
                    );
                }

                renderAreas(json.data || []);

                status.textContent =
                    'Pilih wilayah yang sesuai dengan tujuanmu.';

            } catch (error) {

                suggestions.innerHTML =
                    '<div class="empty-result">' +
                    error.message +
                    '</div>';

                status.textContent =
                    'Terjadi kesalahan saat mencari wilayah.';

            }

        }


        // =====================================
        // MENAMPILKAN HASIL PENCARIAN
        // URUTAN ALFABET A-Z
        // =====================================

        function renderAreas(areas) {

            suggestions.innerHTML = '';
            suggestions.style.display = 'block';

            if (!areas.length) {

                suggestions.innerHTML =
                    '<div class="empty-result">' +
                    'Wilayah tidak ditemukan.' +
                    '</div>';

                return;
            }

            // Mengurutkan nama wilayah A-Z

            const sortedAreas = [...areas].sort((a, b) => {

                const nameComparison = String(a.name).localeCompare(
                    String(b.name),
                    'id',
                    { sensitivity: 'base' }
                );

                if (nameComparison !== 0) {
                    return nameComparison;
                }

                return String(a.level).localeCompare(
                    String(b.level),
                    'id'
                );

            });


            sortedAreas.forEach(area => {

                const item = document.createElement('button');

                item.type = 'button';
                item.className = 'suggestion-item';

                const name = document.createElement('span');
                name.className = 'suggestion-name';
                name.textContent = area.name;

                const type = document.createElement('span');
                type.className = 'suggestion-type';
                type.textContent =
                    areaLabels[area.level] || 'Wilayah';

                item.appendChild(name);
                item.appendChild(type);

                item.addEventListener('click', () => {
                    selectArea(area);
                });

                suggestions.appendChild(item);

            });

        }


        // =====================================
        // MEMILIH WILAYAH
        // =====================================

        async function selectArea(area) {

            selectedPath.push(area.name);

            searchInput.value = area.name;
            areaCode.value = '';

            selectedArea.textContent =
                'Wilayah dipilih: ' +
                selectedPath.join(' → ');

            if (area.level === 'village') {

                const code = String(area.code);

                // Mengubah kode wilayah menjadi format BMKG
                // Contoh: 3573041005 menjadi 35.73.04.1005

                if (!/^\d{10}$/.test(code)) {
                    status.textContent =
                        'Format kode wilayah tidak valid.';

                    return;
                }

                areaCode.value =
                    code.slice(0, 2) + '.' +
                    code.slice(2, 4) + '.' +
                    code.slice(4, 6) + '.' +
                    code.slice(6, 10);

                suggestions.style.display = 'none';

                status.textContent =
                    'Lokasi sudah dipilih. Silakan lihat perkiraan cuaca.';

                return;
            }

            await loadChildren(area);

        }


        // =====================================
        // MENGAMBIL DAFTAR WILAYAH BERIKUTNYA
        // =====================================

        async function loadChildren(area) {

            suggestions.style.display = 'block';

            suggestions.innerHTML =
                '<div class="empty-result">' +
                'Memuat daftar wilayah...' +
                '</div>';

            try {

                const response = await fetch(
                    '/api/areas/children?level=' +
                    encodeURIComponent(area.level) +
                    '&code=' +
                    encodeURIComponent(area.code)
                );

                const json = await response.json();

                if (!response.ok || !json.success) {
                    throw new Error(
                        json.message || 'Gagal mengambil daftar wilayah.'
                    );
                }

                renderAreas(json.data || []);

                if (!json.data || !json.data.length) {
                    throw new Error(
                        'Wilayah berikutnya tidak ditemukan.'
                    );
                }

                status.textContent =
                    'Silakan pilih wilayah berikutnya.';

            } catch (error) {

                suggestions.innerHTML =
                    '<div class="empty-result">' +
                    error.message +
                    '</div>';

            }

        }


        // =====================================
        // ANALISIS REKOMENDASI PERJALANAN
        // =====================================

        function analyzeRecommendation(forecasts) {

            const recommendation =
                document.getElementById('recommendation');

            const title =
                document.getElementById('recommendation-title');

            const description =
                document.getElementById('recommendation-description');


            // Mencari perkiraan cuaca yang menunjukkan hujan

            const rainyWeather = forecasts.filter(item => {

                const condition =
                    (item.weather_desc || '').toLowerCase();

                const rainfall = Number(item.tp) || 0;

                return (
                    condition.includes('hujan') ||
                    rainfall > 0
                );

            });


            // Mencari kondisi cuaca yang lebih berat

            const severeWeather = forecasts.filter(item => {

                const condition =
                    (item.weather_desc || '').toLowerCase();

                const rainfall = Number(item.tp) || 0;

                return (
                    condition.includes('lebat') ||
                    condition.includes('sedang') ||
                    condition.includes('petir') ||
                    condition.includes('badai') ||
                    rainfall >= 10
                );

            });


            // Mengelompokkan waktu hujan berdasarkan tanggal

            const rainyGroups = {};

            rainyWeather.forEach(item => {

                const dateTime =
                    item.local_datetime || item.datetime || '';

                const [date, time] = dateTime.split(' ');

                if (!date || !time) return;

                if (!rainyGroups[date]) {
                    rainyGroups[date] = [];
                }

                rainyGroups[date].push(time.slice(0, 5));

            });


            const rainyTimes = Object.entries(rainyGroups).map(
                ([date, times]) => {

                    const formattedDate =
                        new Date(date + 'T00:00:00').toLocaleDateString(
                            'id-ID',
                            {
                                day: 'numeric',
                                month: 'long',
                                year: 'numeric'
                            }
                        );

                    const uniqueTimes = [...new Set(times)];

                    return (
                        formattedDate + ': ' +
                        uniqueTimes.join(', ')
                    );

                }
            );


            recommendation.style.display = 'block';


            // KONDISI 1: CUACA BERAT

            if (severeWeather.length > 0) {

                recommendation.className =
                    'recommendation bad';

                title.textContent =
                    'Kurang Disarankan untuk Berkunjung';

                description.textContent =
                    'Terdapat perkiraan cuaca yang perlu diwaspadai. ' +
                    'Perjalanan sebaiknya dipertimbangkan kembali. ' +
                    'Perhatikan kondisi cuaca dan informasi resmi sebelum berangkat.';

            }


            // KONDISI 2: TERDAPAT HUJAN

            else if (rainyWeather.length > 0) {

                recommendation.className =
                    'recommendation caution';

                title.textContent =
                    'Perlu Waspada';

                description.textContent =
                    'Terdapat perkiraan hujan dalam beberapa waktu.\n\n' +
                    rainyTimes.join('\n') +
                    '\n\nPerjalanan masih dapat dipertimbangkan, ' +
                    'tetapi sebaiknya siapkan payung atau jas hujan.';

            }


            // KONDISI 3: TIDAK ADA INDIKASI HUJAN

            else {

                recommendation.className =
                    'recommendation good';

                title.textContent =
                    'Cocok untuk Dipertimbangkan';

                description.textContent =
                    'Tidak ditemukan indikasi hujan dalam periode perkiraan. ' +
                    'Cuaca relatif mendukung untuk melakukan perjalanan. ' +
                    'Tetap periksa informasi cuaca terbaru sebelum berangkat.';

            }

        }


        // =====================================
        // MENGAMBIL PERKIRAAN CUACA DARI BMKG
        // =====================================

        async function getWeather() {

            const adm4 = areaCode.value;

            const result =
                document.getElementById('result');

            const forecastList =
                document.getElementById('forecast-list');

            const button =
                document.getElementById('weather-button');

            const recommendation =
                document.getElementById('recommendation');


            if (!adm4) {

                status.textContent =
                    'Silakan pilih wilayah sampai tingkat desa atau kelurahan.';

                return;

            }


            status.textContent =
                'Sedang mengambil data perkiraan cuaca...';

            result.style.display = 'none';

            button.disabled = true;
            button.textContent = 'Memuat data cuaca...';


            try {

                const response = await fetch(
                    '/api/weather?adm4=' +
                    encodeURIComponent(adm4)
                );

                const json = await response.json();

                if (!response.ok || !json.success) {
                    throw new Error(
                        json.message || 'Gagal mengambil data cuaca.'
                    );
                }


                const bmkg = json.data;

                const lokasi =
                    bmkg.lokasi ??
                    bmkg.data?.[0]?.lokasi;

                const kelompokCuaca =
                    bmkg.data?.[0]?.cuaca ?? [];

                const forecasts = kelompokCuaca.flat(Infinity);


                if (!forecasts.length) {
                    throw new Error(
                        'Data perkiraan cuaca tidak tersedia.'
                    );
                }


                // Menampilkan lokasi

                document.getElementById('location-name').textContent =
                    lokasi?.desa || 'Wilayah tujuan';

                document.getElementById('location-detail').textContent =
                    [
                        lokasi?.kecamatan,
                        lokasi?.kotkab,
                        lokasi?.provinsi
                    ].filter(Boolean).join(', ');


                // Menampilkan rekomendasi

                analyzeRecommendation(forecasts);


                // Menghapus kartu cuaca sebelumnya

                forecastList.innerHTML = '';


                // Menampilkan maksimal 12 perkiraan

                forecasts.slice(0, 12).forEach(item => {

                    const card = document.createElement('div');

                    card.className = 'forecast-item';


                    const waktu =
                        item.local_datetime ||
                        item.datetime ||
                        '-';

                    const suhu =
                        item.t != null
                            ? item.t + ' °C'
                            : '-';

                    const hujan =
                        item.tp != null
                            ? item.tp + ' mm'
                            : '-';

                    const kelembapan =
                        item.hu != null
                            ? item.hu + '%'
                            : '-';

                    const kondisi =
                        item.weather_desc ||
                        'Tidak tersedia';


                    const timeElement =
                        document.createElement('h3');

                    timeElement.textContent = waktu;


                    const temperatureElement =
                        document.createElement('div');

                    temperatureElement.className = 'temperature';
                    temperatureElement.textContent = suhu;


                    const conditionElement =
                        document.createElement('p');

                    const conditionStrong =
                        document.createElement('strong');

                    conditionStrong.textContent = kondisi;
                    conditionElement.appendChild(conditionStrong);


                    const rainElement =
                        document.createElement('p');

                    rainElement.textContent =
                        'Curah hujan: ' + hujan;


                    const humidityElement =
                        document.createElement('p');

                    humidityElement.textContent =
                        'Kelembapan: ' + kelembapan;


                    card.appendChild(timeElement);
                    card.appendChild(temperatureElement);
                    card.appendChild(conditionElement);
                    card.appendChild(rainElement);
                    card.appendChild(humidityElement);

                    forecastList.appendChild(card);

                });


                status.textContent =
                    'Data perkiraan cuaca berhasil dimuat.';

                result.style.display = 'block';


            } catch (error) {

                status.textContent =
                    'Terjadi kesalahan: ' + error.message;

                result.style.display = 'none';

            } finally {

                button.disabled = false;
                button.textContent = 'Lihat Perkiraan Cuaca';

            }

        }

    </script>

</body>
</html>
