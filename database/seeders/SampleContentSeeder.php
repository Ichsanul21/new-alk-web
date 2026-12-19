<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProjects();
        $this->seedArticles();
    }

    private function seedProjects(): void
    {
        $projects = [
            [
                'slug' => 'dashboard-operasional',
                'slug_en' => 'operations-dashboard',
                'title' => ['id' => 'Dashboard operasional', 'en' => 'Operations dashboard'],
                'summary' => [
                    'id' => 'Satu layar untuk stok, produksi, dan pengiriman harian.',
                    'en' => 'One screen for daily stock, production, and shipping.',
                ],
                'body' => [
                    'id' => "## Konteks\n\nTim operasional menerima data stok, produksi, dan pengiriman dari tiga sumber berbeda. Setiap pagi, angka disalin manual ke satu spreadsheet sebelum rapat.\n\n## Pendekatan\n\nKami memetakan alur data dari sumbernya, menyamakan nama status, lalu membangun satu dashboard yang membaca data tersebut secara langsung.\n\n## Hasil\n\nSatu layar menampilkan stok, progres produksi, dan jadwal kirim. Tim dapat membuka detail per baris tanpa berpindah aplikasi.\n\n- Satu sumber status untuk stok dan produksi.\n- Ringkasan harian yang bisa dibaca di ponsel.\n- Riwayat perubahan untuk audit internal.",
                    'en' => "## Context\n\nThe operations team receives stock, production, and shipping data from three different sources. Every morning, the numbers are copied by hand into one spreadsheet before the meeting.\n\n## Approach\n\nWe mapped the data flow from its sources, aligned status names, then built one dashboard that reads the data directly.\n\n## Result\n\nOne screen shows stock, production progress, and shipping schedules. The team can open row details without switching applications.\n\n- One status source for stock and production.\n- A daily summary that reads well on a phone.\n- Change history for internal review.",
                ],
                'body_html' => [
                    'id' => "<h2>Konteks</h2>\n<p>Tim operasional menerima data stok, produksi, dan pengiriman dari tiga sumber berbeda. Setiap pagi, angka disalin manual ke satu spreadsheet sebelum rapat.</p>\n<h2>Pendekatan</h2>\n<p>Kami memetakan alur data dari sumbernya, menyamakan nama status, lalu membangun satu dashboard yang membaca data tersebut secara langsung.</p>\n<h2>Hasil</h2>\n<p>Satu layar menampilkan stok, progres produksi, dan jadwal kirim. Tim dapat membuka detail per baris tanpa berpindah aplikasi.</p>\n<ul><li>Satu sumber status untuk stok dan produksi.</li><li>Ringkasan harian yang bisa dibaca di ponsel.</li><li>Riwayat perubahan untuk audit internal.</li></ul>",
                    'en' => "<h2>Context</h2>\n<p>The operations team receives stock, production, and shipping data from three different sources. Every morning, the numbers are copied by hand into one spreadsheet before the meeting.</p>\n<h2>Approach</h2>\n<p>We mapped the data flow from its sources, aligned status names, then built one dashboard that reads the data directly.</p>\n<h2>Result</h2>\n<p>One screen shows stock, production progress, and shipping schedules. The team can open row details without switching applications.</p>\n<ul><li>One status source for stock and production.</li><li>A daily summary that reads well on a phone.</li><li>Change history for internal review.</li></ul>",
                ],
                'ai_summary' => [
                    'id' => 'Contoh studi kasus dashboard operasional yang menyatukan data stok, produksi, dan pengiriman. Fokusnya adalah satu sumber status, ringkasan harian, dan riwayat perubahan agar tim dapat bekerja dari angka yang sama.',
                    'en' => 'A sample operations dashboard case study that unifies stock, production, and shipping data. It focuses on one status source, a daily summary, and change history so the team works from the same numbers.',
                ],
                'meta_title' => [
                    'id' => 'Dashboard operasional untuk tim harian Anda | Alenkosa',
                    'en' => 'Operations dashboard for daily team decisions | Alenkosa',
                ],
                'meta_description' => [
                    'id' => 'Alur dashboard operasional yang menyatukan stok, produksi, dan pengiriman harian dalam satu layar kerja yang mudah dibaca oleh tim lapangan dan manajemen.',
                    'en' => 'An operations dashboard flow that brings stock, production, and daily shipping into one workspace that field teams and managers can read at a glance.',
                ],
                'icon' => 'data',
                'images' => [
                    ['path' => 'samples/projects/dashboard-1.svg', 'alt' => ['id' => 'Ilustrasi dashboard operasional dengan kartu ringkasan dan grafik batang.', 'en' => 'Operations dashboard illustration with summary cards and a bar chart.'], 'caption' => ['id' => 'Ringkasan operasional harian.', 'en' => 'Daily operations summary.']],
                    ['path' => 'samples/projects/dashboard-2.svg', 'alt' => ['id' => 'Ilustrasi alur data dari sumber operasional menuju dashboard.', 'en' => 'Data flow illustration from operational sources to a dashboard.'], 'caption' => ['id' => 'Alur data dari sumber ke layar kerja.', 'en' => 'Data flow from source to workspace.']],
                ],
                'sort_order' => 0,
                'is_featured' => true,
                'published_at' => now()->subDays(30),
            ],
            [
                'slug' => 'monitoring-sensor',
                'slug_en' => 'sensor-monitoring',
                'title' => ['id' => 'Monitoring sensor', 'en' => 'Sensor monitoring'],
                'summary' => [
                    'id' => 'Suhu, kelembapan, dan status alat dalam satu peta.',
                    'en' => 'Temperature, humidity, and device status on one map.',
                ],
                'body' => [
                    'id' => "## Konteks\n\nPerangkat lapangan mengirim pembacaan suhu, kelembapan, dan status daya dari beberapa titik. Data mentah masuk ke basis data, tetapi tim belum punya cara cepat untuk melihat titik yang perlu diperiksa.\n\n## Pendekatan\n\nKami menyusun peta status perangkat, aturan ambang batas, dan tampilan riwayat pembacaan. Setiap titik membawa informasi waktu terakhir data masuk.\n\n## Hasil\n\nTim dapat melihat titik yang aktif, titik yang terlambat mengirim data, dan perubahan pembacaan terakhir. Pemeriksaan lapangan dimulai dari daftar yang sudah diprioritaskan.\n\n- Peta titik sensor dengan status koneksi.\n- Ambang batas yang bisa diubah dari panel.\n- Riwayat pembacaan untuk tiap perangkat.",
                    'en' => "## Context\n\nField devices send temperature, humidity, and power status readings from several points. Raw data reaches the database, but the team has no quick way to see which points need attention.\n\n## Approach\n\nWe arranged a device status map, threshold rules, and a reading history view. Each point carries the last time data arrived.\n\n## Result\n\nThe team can see active points, points that are late in sending data, and the latest reading change. Field checks start from a prioritized list.\n\n- Sensor point map with connection status.\n- Thresholds that can be changed from the panel.\n- Reading history for each device.",
                ],
                'body_html' => [
                    'id' => "<h2>Konteks</h2>\n<p>Perangkat lapangan mengirim pembacaan suhu, kelembapan, dan status daya dari beberapa titik. Data mentah masuk ke basis data, tetapi tim belum punya cara cepat untuk melihat titik yang perlu diperiksa.</p>\n<h2>Pendekatan</h2>\n<p>Kami menyusun peta status perangkat, aturan ambang batas, dan tampilan riwayat pembacaan. Setiap titik membawa informasi waktu terakhir data masuk.</p>\n<h2>Hasil</h2>\n<p>Tim dapat melihat titik yang aktif, titik yang terlambat mengirim data, dan perubahan pembacaan terakhir. Pemeriksaan lapangan dimulai dari daftar yang sudah diprioritaskan.</p>\n<ul><li>Peta titik sensor dengan status koneksi.</li><li>Ambang batas yang bisa diubah dari panel.</li><li>Riwayat pembacaan untuk tiap perangkat.</li></ul>",
                    'en' => "<h2>Context</h2>\n<p>Field devices send temperature, humidity, and power status readings from several points. Raw data reaches the database, but the team has no quick way to see which points need attention.</p>\n<h2>Approach</h2>\n<p>We arranged a device status map, threshold rules, and a reading history view. Each point carries the last time data arrived.</p>\n<h2>Result</h2>\n<p>The team can see active points, points that are late in sending data, and the latest reading change. Field checks start from a prioritized list.</p>\n<ul><li>Sensor point map with connection status.</li><li>Thresholds that can be changed from the panel.</li><li>Reading history for each device.</li></ul>",
                ],
                'ai_summary' => [
                    'id' => 'Contoh studi kasus monitoring sensor yang menampilkan suhu, kelembapan, dan status perangkat pada satu peta. Fokusnya adalah status koneksi, ambang batas, dan riwayat pembacaan untuk pemeriksaan lapangan.',
                    'en' => 'A sample sensor monitoring case study that shows temperature, humidity, and device status on one map. It focuses on connection status, thresholds, and reading history for field checks.',
                ],
                'meta_title' => [
                    'id' => 'Monitoring sensor lapangan dalam satu peta | Alenkosa',
                    'en' => 'Field sensor monitoring on a single map | Alenkosa',
                ],
                'meta_description' => [
                    'id' => 'Alur monitoring sensor yang menampilkan suhu, kelembapan, dan status perangkat pada satu peta, dengan ambang batas dan riwayat pembacaan untuk pemeriksaan.',
                    'en' => 'A sensor monitoring flow that shows temperature, humidity, and device status on one map, with thresholds and reading history for daily field checks.',
                ],
                'icon' => 'iot',
                'images' => [
                    ['path' => 'samples/projects/sensor-1.svg', 'alt' => ['id' => 'Ilustrasi peta sensor dengan titik perangkat dan grafik pembacaan.', 'en' => 'Sensor map illustration with device points and reading charts.'], 'caption' => ['id' => 'Peta titik sensor dan ringkasan pembacaan.', 'en' => 'Sensor point map and reading summary.']],
                    ['path' => 'samples/projects/sensor-2.svg', 'alt' => ['id' => 'Ilustrasi perangkat sensor yang terhubung ke panel monitoring.', 'en' => 'Sensor device illustration connected to a monitoring panel.'], 'caption' => ['id' => 'Perangkat lapangan terhubung ke panel.', 'en' => 'Field devices connected to the panel.']],
                ],
                'sort_order' => 1,
                'is_featured' => false,
                'published_at' => now()->subDays(20),
            ],
            [
                'slug' => 'pencarian-arsip',
                'slug_en' => 'archive-search',
                'title' => ['id' => 'Pencarian arsip', 'en' => 'Archive search'],
                'summary' => [
                    'id' => 'Cari dokumen lama dengan kalimat biasa.',
                    'en' => 'Find old documents with a normal sentence.',
                ],
                'body' => [
                    'id' => "## Konteks\n\nArsip dokumen tersimpan dalam beberapa folder dan format. Tim sering menghabiskan waktu membuka berkas satu per satu untuk menemukan dokumen yang relevan.\n\n## Pendekatan\n\nKami menyiapkan indeks teks dari dokumen yang diizinkan, menambahkan filter tanggal dan jenis berkas, lalu menyusun halaman hasil yang menampilkan kutipan singkat.\n\n## Hasil\n\nPengguna dapat menulis pertanyaan dengan kalimat biasa, lalu mempersempit hasil lewat filter. Hak akses tetap mengikuti aturan dokumen asal.\n\n- Pencarian teks pada arsip yang diizinkan.\n- Filter tanggal, jenis berkas, dan unit kerja.\n- Kutipan hasil untuk memeriksa relevansi.",
                    'en' => "## Context\n\nDocument archives live in several folders and formats. The team often spends time opening files one by one to find relevant documents.\n\n## Approach\n\nWe prepared a text index from permitted documents, added date and file type filters, then built a results page that shows a short excerpt.\n\n## Result\n\nUsers can write a question in a normal sentence, then narrow the results with filters. Access rights still follow the source document rules.\n\n- Text search across permitted archives.\n- Filters for date, file type, and work unit.\n- Result excerpts for checking relevance.",
                ],
                'body_html' => [
                    'id' => "<h2>Konteks</h2>\n<p>Arsip dokumen tersimpan dalam beberapa folder dan format. Tim sering menghabiskan waktu membuka berkas satu per satu untuk menemukan dokumen yang relevan.</p>\n<h2>Pendekatan</h2>\n<p>Kami menyiapkan indeks teks dari dokumen yang diizinkan, menambahkan filter tanggal dan jenis berkas, lalu menyusun halaman hasil yang menampilkan kutipan singkat.</p>\n<h2>Hasil</h2>\n<p>Pengguna dapat menulis pertanyaan dengan kalimat biasa, lalu mempersempit hasil lewat filter. Hak akses tetap mengikuti aturan dokumen asal.</p>\n<ul><li>Pencarian teks pada arsip yang diizinkan.</li><li>Filter tanggal, jenis berkas, dan unit kerja.</li><li>Kutipan hasil untuk memeriksa relevansi.</li></ul>",
                    'en' => "<h2>Context</h2>\n<p>Document archives live in several folders and formats. The team often spends time opening files one by one to find relevant documents.</p>\n<h2>Approach</h2>\n<p>We prepared a text index from permitted documents, added date and file type filters, then built a results page that shows a short excerpt.</p>\n<h2>Result</h2>\n<p>Users can write a question in a normal sentence, then narrow the results with filters. Access rights still follow the source document rules.</p>\n<ul><li>Text search across permitted archives.</li><li>Filters for date, file type, and work unit.</li><li>Result excerpts for checking relevance.</li></ul>",
                ],
                'ai_summary' => [
                    'id' => 'Contoh studi kasus pencarian arsip yang memakai indeks teks, filter tanggal, dan jenis berkas. Fokusnya adalah hasil yang relevan, kutipan singkat, dan hak akses yang tetap mengikuti dokumen asal.',
                    'en' => 'A sample archive search case study that uses a text index, date filters, and file types. It focuses on relevant results, short excerpts, and access rights that follow the source documents.',
                ],
                'meta_title' => [
                    'id' => 'Pencarian arsip dokumen dengan kalimat biasa | Alenkosa',
                    'en' => 'Archive document search with a normal sentence | Alenkosa',
                ],
                'meta_description' => [
                    'id' => 'Alur pencarian arsip yang memakai indeks teks, filter tanggal, dan jenis berkas, sehingga tim dapat menemukan dokumen relevan tanpa membuka satu per satu.',
                    'en' => 'An archive search flow that uses a text index, date filters, and file types so teams can find relevant documents without opening files one by one.',
                ],
                'icon' => 'ai',
                'images' => [
                    ['path' => 'samples/projects/archive-1.svg', 'alt' => ['id' => 'Ilustrasi tumpukan dokumen dengan tanda centang hasil pencarian.', 'en' => 'Document stack illustration with a search result check mark.'], 'caption' => ['id' => 'Hasil pencarian yang sudah diperiksa.', 'en' => 'A reviewed search result.']],
                    ['path' => 'samples/projects/archive-2.svg', 'alt' => ['id' => 'Ilustrasi kotak pencarian dan filter arsip dokumen.', 'en' => 'Archive search box and filter illustration.'], 'caption' => ['id' => 'Filter arsip berdasarkan tanggal dan jenis.', 'en' => 'Archive filters by date and type.']],
                ],
                'sort_order' => 2,
                'is_featured' => false,
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($projects as $data) {
            $images = $data['images'];
            unset($data['images']);

            $project = Project::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, [
                    'cover_path' => $images[0]['path'],
                    'cover_alt' => $images[0]['alt']['id'],
                    'robots' => 'noindex,nofollow',
                    'schema_type' => 'CreativeWork',
                    'is_sample' => true,
                ]),
            );

            foreach ($images as $index => $image) {
                $project->images()->updateOrCreate(
                    ['sort_order' => $index],
                    [
                        'path' => $image['path'],
                        'alt' => $image['alt'],
                        'caption' => $image['caption'],
                    ],
                );
            }

            $project->images()->where('sort_order', '>=', count($images))->delete();
        }
    }

    private function seedArticles(): void
    {
        $categories = Category::query()->pluck('id', 'slug');
        $authorId = User::query()->where('is_admin', true)->orderBy('id')->value('id');

        $articles = [
            [
                'slug' => 'dashboard-yang-berhenti-dibuka',
                'slug_en' => 'the-dashboard-nobody-opens',
                'category_slug' => 'software',
                'title' => ['id' => 'Dashboard yang berhenti dibuka', 'en' => 'The dashboard nobody opens'],
                'excerpt' => [
                    'id' => 'Mengapa dashboard pertama jarang dipakai setelah peluncuran, dan pertanyaan yang perlu dijawab sebelum membangun yang berikutnya.',
                    'en' => 'Why the first dashboard stops being used after launch, and the questions to answer before building the next one.',
                ],
                'body' => [
                    'id' => "Dashboard pertama sering dibuka setiap hari pada minggu awal, lalu perlahan ditinggalkan. Penyebabnya jarang ada pada grafik yang kurang menarik. Biasanya ada pertanyaan tim yang tidak terjawab oleh layar tersebut.\n\n## Mulai dari keputusan\n\nSebelum menambah kartu, tanyakan keputusan apa yang harus diambil dari layar itu. Jika jawabannya tidak jelas, dashboard hanya menjadi arsip angka.\n\n## Kurangi langkah\n\nSetiap klik tambahan membuat tim kembali ke spreadsheet. Letakkan angka yang paling sering dicari di bagian atas, dan tampilkan sumber datanya.\n\n## Ukur pemakaian\n\nCatat halaman yang dibuka, filter yang dipakai, dan pertanyaan yang muncul di rapat. Data pemakaian membantu menentukan bagian yang layak dipertahankan.\n\n- Tentukan satu keputusan utama.\n- Tempatkan angka kunci di awal.\n- Tinjau pemakaian setelah dua minggu.",
                    'en' => "The first dashboard is often opened every day during the first week, then slowly left behind. The cause is rarely an unattractive chart. Usually there is a team question the screen does not answer.\n\n## Start from a decision\n\nBefore adding cards, ask which decision the screen should support. If the answer is unclear, the dashboard becomes an archive of numbers.\n\n## Remove steps\n\nEvery extra click sends the team back to a spreadsheet. Put the numbers people look for most at the top, and show where the data comes from.\n\n## Measure use\n\nRecord the pages opened, the filters used, and the questions raised in meetings. Usage data helps decide which parts deserve to stay.\n\n- Name one main decision.\n- Put the key numbers first.\n- Review usage after two weeks.",
                ],
                'body_html' => [
                    'id' => "<p>Dashboard pertama sering dibuka setiap hari pada minggu awal, lalu perlahan ditinggalkan. Penyebabnya jarang ada pada grafik yang kurang menarik. Biasanya ada pertanyaan tim yang tidak terjawab oleh layar tersebut.</p>\n<h2>Mulai dari keputusan</h2>\n<p>Sebelum menambah kartu, tanyakan keputusan apa yang harus diambil dari layar itu. Jika jawabannya tidak jelas, dashboard hanya menjadi arsip angka.</p>\n<h2>Kurangi langkah</h2>\n<p>Setiap klik tambahan membuat tim kembali ke spreadsheet. Letakkan angka yang paling sering dicari di bagian atas, dan tampilkan sumber datanya.</p>\n<h2>Ukur pemakaian</h2>\n<p>Catat halaman yang dibuka, filter yang dipakai, dan pertanyaan yang muncul di rapat. Data pemakaian membantu menentukan bagian yang layak dipertahankan.</p>\n<ul><li>Tentukan satu keputusan utama.</li><li>Tempatkan angka kunci di awal.</li><li>Tinjau pemakaian setelah dua minggu.</li></ul>",
                    'en' => "<p>The first dashboard is often opened every day during the first week, then slowly left behind. The cause is rarely an unattractive chart. Usually there is a team question the screen does not answer.</p>\n<h2>Start from a decision</h2>\n<p>Before adding cards, ask which decision the screen should support. If the answer is unclear, the dashboard becomes an archive of numbers.</p>\n<h2>Remove steps</h2>\n<p>Every extra click sends the team back to a spreadsheet. Put the numbers people look for most at the top, and show where the data comes from.</p>\n<h2>Measure use</h2>\n<p>Record the pages opened, the filters used, and the questions raised in meetings. Usage data helps decide which parts deserve to stay.</p>\n<ul><li>Name one main decision.</li><li>Put the key numbers first.</li><li>Review usage after two weeks.</li></ul>",
                ],
                'ai_summary' => [
                    'id' => 'Catatan tentang dashboard yang berhenti dipakai setelah peluncuran. Isinya membahas keputusan utama, pengurangan langkah, dan cara mengukur pemakaian agar layar kerja tetap relevan.',
                    'en' => 'A note about dashboards that stop being used after launch. It covers the main decision, removing steps, and measuring use so the workspace stays relevant over time.',
                ],
                'meta_title' => [
                    'id' => 'Mengapa dashboard berhenti dibuka setelah rilis | Alenkosa',
                    'en' => 'Why the dashboard stops being opened after launch | Alenkosa',
                ],
                'meta_description' => [
                    'id' => 'Catatan tentang dashboard yang berhenti dibuka setelah peluncuran, dari keputusan utama dan pengurangan langkah hingga cara mengukur pemakaian.',
                    'en' => 'A note on dashboards that stop being opened after launch, from choosing the main decision and removing steps to measuring use and keeping the screen relevant.',
                ],
                'icon' => 'software',
                'published_at' => now()->subDays(18),
            ],
            [
                'slug' => 'data-sensor-yang-tidak-rapi',
                'slug_en' => 'messy-sensor-data',
                'category_slug' => 'data-ai',
                'title' => ['id' => 'Data sensor yang tidak rapi', 'en' => 'Messy sensor data'],
                'excerpt' => [
                    'id' => 'Tiga hal yang biasanya salah sebelum dashboard sensor dibuat, dari nama kolom hingga waktu perangkat.',
                    'en' => 'Three things that usually go wrong before a sensor dashboard is built, from column names to device time.',
                ],
                'body' => [
                    'id' => "Data sensor terlihat sederhana sampai angkanya harus dibandingkan antar perangkat. Di titik itu, perbedaan nama kolom dan waktu menjadi masalah yang mahal.\n\n## Nama yang berubah\n\nSatu perangkat mengirim `temp`, perangkat lain mengirim `temperature`. Keduanya masuk ke tabel yang sama tanpa pemetaan. Dashboard lalu memilih salah satu dan mengabaikan yang lain.\n\n## Waktu yang berbeda\n\nPerangkat lapangan sering memakai zona waktu berbeda atau jam yang tidak tersinkron. Tanpa waktu acuan, urutan kejadian sulit dipercaya.\n\n## Nilai kosong\n\nSensor dapat berhenti mengirim data tanpa mengirim nilai nol. Dashboard perlu membedakan data kosong dari pembacaan nol agar tidak mengambil kesimpulan yang salah.\n\n- Samakan nama kolom sebelum menyimpan.\n- Simpan waktu acuan dan waktu perangkat.\n- Tandai data kosong secara eksplisit.",
                    'en' => "Sensor data looks simple until numbers must be compared across devices. At that point, different column names and clocks become an expensive problem.\n\n## Changing names\n\nOne device sends `temp`, another sends `temperature`. Both land in the same table without mapping. The dashboard then picks one and ignores the other.\n\n## Different clocks\n\nField devices often use different time zones or clocks that are not synced. Without a reference time, the order of events is hard to trust.\n\n## Empty values\n\nA sensor can stop sending data without sending zero. The dashboard must separate empty data from a zero reading so it does not draw the wrong conclusion.\n\n- Align column names before storage.\n- Store both reference time and device time.\n- Mark empty data explicitly.",
                ],
                'body_html' => [
                    'id' => "<p>Data sensor terlihat sederhana sampai angkanya harus dibandingkan antar perangkat. Di titik itu, perbedaan nama kolom dan waktu menjadi masalah yang mahal.</p>\n<h2>Nama yang berubah</h2>\n<p>Satu perangkat mengirim <code>temp</code>, perangkat lain mengirim <code>temperature</code>. Keduanya masuk ke tabel yang sama tanpa pemetaan. Dashboard lalu memilih salah satu dan mengabaikan yang lain.</p>\n<h2>Waktu yang berbeda</h2>\n<p>Perangkat lapangan sering memakai zona waktu berbeda atau jam yang tidak tersinkron. Tanpa waktu acuan, urutan kejadian sulit dipercaya.</p>\n<h2>Nilai kosong</h2>\n<p>Sensor dapat berhenti mengirim data tanpa mengirim nilai nol. Dashboard perlu membedakan data kosong dari pembacaan nol agar tidak mengambil kesimpulan yang salah.</p>\n<ul><li>Samakan nama kolom sebelum menyimpan.</li><li>Simpan waktu acuan dan waktu perangkat.</li><li>Tandai data kosong secara eksplisit.</li></ul>",
                    'en' => "<p>Sensor data looks simple until numbers must be compared across devices. At that point, different column names and clocks become an expensive problem.</p>\n<h2>Changing names</h2>\n<p>One device sends <code>temp</code>, another sends <code>temperature</code>. Both land in the same table without mapping. The dashboard then picks one and ignores the other.</p>\n<h2>Different clocks</h2>\n<p>Field devices often use different time zones or clocks that are not synced. Without a reference time, the order of events is hard to trust.</p>\n<h2>Empty values</h2>\n<p>A sensor can stop sending data without sending zero. The dashboard must separate empty data from a zero reading so it does not draw the wrong conclusion.</p>\n<ul><li>Align column names before storage.</li><li>Store both reference time and device time.</li><li>Mark empty data explicitly.</li></ul>",
                ],
                'ai_summary' => [
                    'id' => 'Catatan tentang tiga masalah data sensor sebelum dashboard dibuat: nama kolom yang berbeda, waktu perangkat yang tidak sinkron, dan nilai kosong yang disalahartikan sebagai nol.',
                    'en' => 'A note on three sensor data problems before a dashboard is built: different column names, unsynced device clocks, and empty values mistaken for zero readings.',
                ],
                'meta_title' => [
                    'id' => 'Tiga masalah data sensor sebelum dashboard | Alenkosa',
                    'en' => 'Three sensor data problems before the dashboard | Alenkosa',
                ],
                'meta_description' => [
                    'id' => 'Catatan tentang data sensor yang tidak rapi, dari nama kolom berbeda dan waktu perangkat yang tidak sinkron hingga nilai kosong yang disalahartikan sebagai nol.',
                    'en' => 'A note on messy sensor data, from different column names and unsynced device clocks to empty values mistaken for zero readings before a dashboard is built.',
                ],
                'icon' => 'data',
                'published_at' => now()->subDays(12),
            ],
            [
                'slug' => 'sensor-yang-bertahan-di-lapangan',
                'slug_en' => 'sensors-that-survive-the-field',
                'category_slug' => 'iot',
                'title' => ['id' => 'Sensor yang bertahan di lapangan', 'en' => 'Sensors that survive the field'],
                'excerpt' => [
                    'id' => 'Memilih alat berdasarkan tempat pemasangan, bukan katalog, dan hal yang perlu diperiksa sebelum membeli.',
                    'en' => 'Choosing hardware for the site, not the catalog, and what to check before buying.',
                ],
                'body' => [
                    'id' => "Katalog sensor biasanya menampilkan angka terbaik di laboratorium. Di lapangan, yang menentukan adalah tempat alat dipasang, cara listrik tersedia, dan siapa yang merawatnya.\n\n## Baca tempatnya\n\nSuhu, debu, air, dan getaran mengubah cara alat bekerja. Sebelum memilih model, catat kondisi titik pemasangan dan akses untuk perawatan.\n\n## Periksa jalur data\n\nSinyal yang kuat di kantor belum tentu sampai ke titik pemasangan. Uji koneksi di lokasi, termasuk saat cuaca buruk atau saat perangkat lain aktif.\n\n## Siapkan perawatan\n\nAlat yang baik tetap butuh pemeriksaan. Tentukan siapa yang mengganti baterai, membersihkan sensor, dan memeriksa kabel, lalu simpan catatan perangkat.\n\n- Pilih alat sesuai kondisi lokasi.\n- Uji sinyal di titik pemasangan.\n- Siapkan jadwal perawatan sejak awal.",
                    'en' => "Sensor catalogs usually show the best numbers in a lab. In the field, what matters is where the device is installed, how power is available, and who maintains it.\n\n## Read the site\n\nHeat, dust, water, and vibration change how a device works. Before choosing a model, record the conditions at the installation point and the access for maintenance.\n\n## Check the data path\n\nA strong signal in the office does not guarantee it reaches the installation point. Test the connection on site, including in bad weather or when other devices are active.\n\n## Plan maintenance\n\nA good device still needs checks. Decide who replaces batteries, cleans sensors, and inspects cables, then keep a device record.\n\n- Choose hardware for site conditions.\n- Test the signal at the installation point.\n- Set a maintenance schedule from day one.",
                ],
                'body_html' => [
                    'id' => "<p>Katalog sensor biasanya menampilkan angka terbaik di laboratorium. Di lapangan, yang menentukan adalah tempat alat dipasang, cara listrik tersedia, dan siapa yang merawatnya.</p>\n<h2>Baca tempatnya</h2>\n<p>Suhu, debu, air, dan getaran mengubah cara alat bekerja. Sebelum memilih model, catat kondisi titik pemasangan dan akses untuk perawatan.</p>\n<h2>Periksa jalur data</h2>\n<p>Sinyal yang kuat di kantor belum tentu sampai ke titik pemasangan. Uji koneksi di lokasi, termasuk saat cuaca buruk atau saat perangkat lain aktif.</p>\n<h2>Siapkan perawatan</h2>\n<p>Alat yang baik tetap butuh pemeriksaan. Tentukan siapa yang mengganti baterai, membersihkan sensor, dan memeriksa kabel, lalu simpan catatan perangkat.</p>\n<ul><li>Pilih alat sesuai kondisi lokasi.</li><li>Uji sinyal di titik pemasangan.</li><li>Siapkan jadwal perawatan sejak awal.</li></ul>",
                    'en' => "<p>Sensor catalogs usually show the best numbers in a lab. In the field, what matters is where the device is installed, how power is available, and who maintains it.</p>\n<h2>Read the site</h2>\n<p>Heat, dust, water, and vibration change how a device works. Before choosing a model, record the conditions at the installation point and the access for maintenance.</p>\n<h2>Check the data path</h2>\n<p>A strong signal in the office does not guarantee it reaches the installation point. Test the connection on site, including in bad weather or when other devices are active.</p>\n<h2>Plan maintenance</h2>\n<p>A good device still needs checks. Decide who replaces batteries, cleans sensors, and inspects cables, then keep a device record.</p>\n<ul><li>Choose hardware for site conditions.</li><li>Test the signal at the installation point.</li><li>Set a maintenance schedule from day one.</li></ul>",
                ],
                'ai_summary' => [
                    'id' => 'Catatan tentang memilih sensor berdasarkan kondisi lapangan, mulai dari suhu, debu, air, dan akses perawatan hingga pengujian sinyal dan jadwal perawatan perangkat.',
                    'en' => 'A note on choosing sensors for field conditions, from heat, dust, water, and maintenance access to signal testing and a device maintenance schedule.',
                ],
                'meta_title' => [
                    'id' => 'Memilih sensor untuk kondisi lapangan nyata | Alenkosa',
                    'en' => 'Choosing sensors for real field conditions | Alenkosa',
                ],
                'meta_description' => [
                    'id' => 'Catatan tentang memilih sensor berdasarkan kondisi lapangan, dari suhu, debu, air, dan akses perawatan hingga pengujian sinyal dan jadwal perawatan.',
                    'en' => 'A note on choosing sensors for field conditions, from heat, dust, water, and maintenance access to signal testing and a device inspection schedule that lasts.',
                ],
                'icon' => 'iot',
                'published_at' => now()->subDays(6),
            ],
        ];

        foreach ($articles as $data) {
            $categorySlug = $data['category_slug'];
            unset($data['category_slug']);

            Article::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, [
                    'author_id' => $authorId,
                    'category_id' => $categories[$categorySlug] ?? null,
                    'robots' => 'noindex,nofollow',
                    'schema_type' => 'BlogPosting',
                    'is_sample' => true,
                    'is_featured' => false,
                ]),
            );
        }
    }
}
