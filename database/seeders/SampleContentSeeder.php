<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedArticles();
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
