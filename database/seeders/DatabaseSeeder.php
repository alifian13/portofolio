<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Mountain;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'name' => 'Rizky Alifian Ilham',
            'bio' => 'Lulusan S1 Informatika dari Universitas Teknologi Yogyakarta. Memiliki ketertarikan kuat pada Software Engineering, pengembangan aplikasi mobile, dan mengeksplorasi alam.',
            'photo_path' => 'profiles/rizky-potrait.jpg',
            ]);

        Experience::create([
            'title' => 'Mahasiswa Informatika',
            'institution' => 'Universitas Teknologi Yogyakarta',
            'duration' => 'Lulus 2026',
            'description' => 'Menyelesaikan studi dengan fokus pada pengembangan perangkat lunak dan arsitektur sistem informasi.',
            'content' => 
                '<p class="mb-4">Berawal dari tahun 2022 bulan Mei setelah pengumuman hasil UTBK dinyatakan tidak lolos, saya mengambil langkah untuk menempuh pendidikan di pergutruan tinggi swasta.</p>
                <p>Memilih Universitas Teknologi Yogyakarta bukan tanpa sebab, jurusan informatika yang saya inginkan di UTY memiliki akreditasi A, karena itulah saya memilih untuk masuk ke kampus ini.</p>
                <p>Ada hal lain lagi mengapa saya memutuskan untuk berkuliah di kampus ini karena lokasi juga bertepatan di Jogja, sedari dulu saya sudah berencana ingin seklai kuliah di Jogja, entah pelet dari mana saya selalu ingin pergi ke sana.</p>
                <img src="/storage/projects/lulus-uty.jpg" alt="Wisuda" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Alhamdulillah, 3,5 tahun telah saya tempuh di sini, semua hal telah terjadi dan banyak sekali hal yang mengubah sudut pandang saya saat ini.</p><p>Di setiap sudut kota ini ada cerita yang mungkin tak akan pernah bisa terulang. Kraton, Menoreh, Kaliurang, Wonosari, Congcat, Godean, Kasihan, Bambanglipuro, Kretek, Depok, Wates, Sentolo, Glagahsari, Banguntapan, Umbulharjo, Mangunan, Panggang, Imogiri, dan banyak lagi tempat yang menyimpan kenangan bersama orang orang yang ku temui di tahun itu.</p><p>Sampai jumpa di ketidak sengajaan berikutnya kawan, memori kita selalu tersimpan di google drive, hehe.</p>'

        ]);

        Experience::create([
            'title' => 'Grocery Daily Worker',
            'institution' => 'PT Lion Superindo',
            'duration' => 'Februari 2024 - April 2024',
            'description' => 'Menjaga ketersediaan produk pada area Display, Melakukan pengecekan barang dan ketersediaan stok di Gudang serta Melayani Customer untuk menemukan barang yang diinginkan.',
            'content' => '<p class="mb-4">Bekerja di Super Indo memberikan saya perspektif baru mengenai dinamika dunia ritel dan pentingnya manajemen operasional yang efisien. Di sini, saya belajar langsung bagaimana menjaga standar pelayanan...</p><p>Pengalaman ini melatih kedisiplinan dan kemampuan komunikasi saya dalam menghadapi berbagai karakter pelanggan.</p>'
        ]);

        Experience::create([
            'title' => 'Grocery Daily Worker',
            'institution' => 'PT Lion Superindo',
            'duration' => 'Januari 2026 - Maret 2026',
            'description' => 'Menjaga ketersediaan produk pada area Display, Melakukan pengecekan barang dan ketersediaan stok di Gudang serta Melayani Customer untuk menemukan barang yang diinginkan.',
            'content' => '<p class="mb-4">Bekerja di Super Indo memberikan saya perspektif baru mengenai dinamika dunia ritel dan pentingnya manajemen operasional yang efisien. Di sini, saya belajar langsung bagaimana menjaga standar pelayanan...</p><p>Pengalaman ini melatih kedisiplinan dan kemampuan komunikasi saya dalam menghadapi berbagai karakter pelanggan.</p>'        
        ]);
        Project::create([
            'title' => 'Motocare',
            'description' => 'Aplikasi mobile untuk pengingat perawatan motor matic berbasis GPS dan akselerometer.',
            'tech_stack' => 'Flutter, Express.js',
            'image_path' => 'projects/motocare.jpg',
            'content' => '<p class="mb-4">Aplikasi ini saya buat selain untuk project akhir, tema yan gsaya angkat ini lahir dari keresahan saya terhadap motor saya yang terkadang lupa untuk mengganti oli secara rutin. Selain untuk saya, aplikasi ini ditujukan terhadap kaum hawa yang paling sering lalai terhadap kesehatan kendaraan bermotor mereka.</p>
            <h3 class="text-xl font-bold mt-6 mb-2">Tantangan Pengembangan:</h3>
            <ul class="list-disc pl-5 mb-4 space-y-2">
                <li>Mengintegrasikan API OpenStreetMap ke dalam aplikasi.</li>
                <li>Membangun REST API yang tangguh dengan Express.js.</li>
            </ul>
            <img src="/storage/projects/motocare-home.jpg" alt="Homepage" class="w-full h-auto rounded-xl shadow-md mb-6">'
        ]);

        Project::create([
            'title' => 'Ceban',
            'description' => 'Aplikasi pelacakan finansial offline yang mampu membaca notifikasi pembayaran mobile secara otomatis.',
            'tech_stack' => 'Flutter',
            'image_path' => 'projects/ceban.jpg',
            'content' => '<p class="mb-4">Aplikasi ini saya buat karena kemalasan saya untuk mencatat setiap pengeluaran dan pemasukan uang saya. Ketika saya melakukan pembelian saya harus secara manual menginputkan berapa pengeluaran yang telah saya lakukan sebelumnya, maka dari itu saya men=mbuat aplikasi yang dapat membaca notifikasi/email masuk yang menandakan adanya pemasukan atau pepngeluaran dari m-banking maupun dompet digital yang terinstall di smartphone saya. Tetapi apikasi ini masih dalam tahap pengembangan lanjutan karena masih sering terjadi erorr.</p>
            <h3 class="text-xl font-bold mt-6 mb-2">Tantangan Pengembangan:</h3>
            <ul class="list-disc pl-5 mb-4 space-y-2">
                <li>Memprogram aplikasi agar membaca dengan akurat nominal pengeluaran.</li>
                <li>Membedakan notifikasi dari aplikasi lain dengan aplikasi dompet digital.</li>
                <li>Membuat aplikasi tanpa API dari pihak m-Banking.</li>
            </ul>
            <img src="/storage/projects/ceban-home.jpg" alt="Homepage" class="w-full h-auto rounded-xl shadow-md mb-6">'
        ]);
        
        Project::create([
            'title' => 'Ekspedisi & Snorkeling',
            'description' => 'Dokumentasi perjalanan mengeksplorasi tempat-tempat yang belum pernah dituju.',
            'tech_stack' => 'Photography',
            'image_path' => 'projects/gunung-cover.jpg',
            'content' => '<p class="mb-4">Bagi saya, mendaki bukan sekadar mencapai puncak, tetapi tentang manajemen perjalanan, ketahanan fisik, dan menikmati keheningan alam. Berikut adalah beberapa titik yang telah saya jejaki:</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                <div class="p-4 border rounded-lg shadow-sm">
                    <h4 class="font-bold text-lg text-green-700">Gunung Rinjani</h4>
                    <p class="text-sm text-gray-600">Lombok, Nusa Tenggara Barat</p>
                    <p class="mt-2 text-sm">Persiapan fisik dan logistik yang matang terbayar lunas dengan pemandangan Danau Segara Anak.</p>
                </div>
                <div class="p-4 border rounded-lg shadow-sm">
                    <h4 class="font-bold text-lg text-green-700">Gunung Merbabu</h4>
                    <p class="text-sm text-gray-600">Jawa Tengah</p>
                    <p class="mt-2 text-sm">Menyuguhkan sabana yang luar biasa luas dan indah.</p>
                </div>
                <div class="p-4 border rounded-lg shadow-sm">
                    <h4 class="font-bold text-lg text-green-700">Gunung Sindoro & Kembang</h4>
                    <p class="text-sm text-gray-600">Wonosobo, Jawa Tengah</p>
                    <p class="mt-2 text-sm">Tantangan trek tanah yang menguji ketangguhan kaki.</p>
                </div>
            </div>'
        ]);

        Mountain::create([
            'name' => 'Gunung Ungaran',
            'cover_image' => 'projects/ungaran-cover.jpg', 
            'content' => '
                <p class="mb-4">Pendakian Gunung Ungaran via Perantunan adalah salah satu pengalaman terbaik saya. Sabana yang luas dengan latar belakang Gunung Merapi memberikan pemandangan yang tak terlupakan.</p>
                <img src="/storage/projects/ungaran-puncak.jpg" alt="Puncak Ungaran" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 8 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);

        Mountain::create([
            'name' => 'Gunung Merbabu',
            'cover_image' => 'projects/merbabu-cover.jpg', 
            'content' => '
                <p class="mb-4">Pendakian Gunung Merbabu via Selo adalah salah satu pengalaman terbaik saya. Sabana yang luas dengan latar belakang Gunung Merapi memberikan pemandangan yang tak terlupakan.</p>
                <img src="/storage/projects/merbabu-puncak.jpg" alt="Puncak Merbabu" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 8 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);

        Mountain::create([
            'name' => 'Gunung Mongkrang',
            'cover_image' => 'projects/mongkrang-cover.jpg', 
            'content' => '
                <p class="mb-4">Pendakian Gunung Mongkrang adalah salah satu pengalaman terbaik saya. Sabana yang luas dengan latar belakang Gunung Merapi memberikan pemandangan yang tak terlupakan.</p>
                <img src="/storage/projects/mongkrang-puncak.jpg" alt="Puncak Mongkrang" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 8 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);

        Mountain::create([
            'name' => 'Gunung Jokolangan',
            'cover_image' => 'projects/jokolangan-cover.jpg', 
            'content' => '
                <p class="mb-4">Pendakian Gunung Jokolangan adalah salah satu pengalaman terbaik saya. Sabana yang luas dengan latar belakang Gunung Merapi memberikan pemandangan yang tak terlupakan.</p>
                <img src="/storage/projects/jokolangan-puncak.jpg" alt="Puncak Jokolangan" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 8 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);
        
        Mountain::create([
            'name' => 'Gunung Sumbing',
            'cover_image' => 'projects/sumbing-cover.jpg', 
            'content' => '
                <p class="mb-4">Saya melakukan pendakian Gunung Sumbing via Gajah Mungkur pada tanggal 4 Agustus 2025 bersama teman saya Mizard dan Mas Bayu.</p>
                <img src="/storage/projects/sumbing-puncak.jpg" alt="Puncak Sumbing" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 7 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);

        Mountain::create([
            'name' => 'Gunung Lawu',
            'cover_image' => 'projects/lawu-cover.jpg', 
            'content' => '
                <p class="mb-4">Saya melakukan pendakian Gunung Lawu via Cemoro Sewu pada tanggal 15 Oktober 2025 bersama pacar saya Cahyaning Dwi Yuliani.</p>
                <img src="/storage/projects/lawu-puncak.jpg" alt="lawu Sindoro" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 7 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);

        Mountain::create([
            'name' => 'Gunung Sindoro',
            'cover_image' => 'projects/sindoro-cover.jpg', 
            'content' => '
                <p class="mb-4">Saya melakukan pendakian Gunung Sindoro via Kledung pada tanggal 17 Desember 2025 bersama teman saya arsya.</p>
                <img src="/storage/projects/sindoro-puncak.jpg" alt="Puncak Sindoro" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 5 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);
        Mountain::create([
            'name' => 'Gunung Andong',
            'cover_image' => 'projects/andong-cover.jpg', 
            'content' => '
                <p class="mb-4">Saya melakukan pendakian Gunung Andong pada tanggal 17 Desember 2025 bersama teman saya arsya.</p>
                <img src="/storage/projects/andong-puncak.jpg" alt="Puncak Andong" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 5 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);
        Mountain::create([
            'name' => 'Gunung Prau',
            'cover_image' => 'projects/prau-cover.jpg', 
            'content' => '
                <p class="mb-4">Saya melakukan pendakian Gunung Prau pada tanggal 17 Desember 2025 bersama teman saya arsya.</p>
                <img src="/storage/projects/prau-puncak.jpg" alt="Puncak Prau" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 5 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);
        Mountain::create([
            'name' => 'Gunung Kembang',
            'cover_image' => 'projects/kembang-cover.jpg', 
            'content' => '
                <p class="mb-4">Saya melakukan pendakian Gunung Kembang pada tanggal 17 Desember 2025 bersama teman saya arsya.</p>
                <img src="/storage/projects/kembang-puncak.jpg" alt="Puncak Kembang" class="w-full h-auto rounded-xl shadow-md mb-6">
                <p>Perjalanan memakan waktu sekitar 5 jam. Cuaca sangat mendukung, meskipun angin di Sabana 2 cukup kencang. Persiapan fisik yang saya lakukan sebulan sebelumnya sangat membantu saat melewati tanjakan macan.</p>
            '
        ]);

        \App\Models\Certificate::create([
            'name' => 'Manajemen Proyek',
            'issuer' => 'Dicoding Indonesia',
            'image_path' => 'certificates/dicoding-manajemen-proyek.jpg',
            'credential_link' => 'https://dicoding.com/certificates/1OP812461ZQK'
        ]);
        \App\Models\Certificate::create([
            'name' => 'Dasar Pemrograman',
            'issuer' => 'Dicoding Indonesia',
            'image_path' => 'certificates/dicoding-dasar-pemrograman.jpg',
            'credential_link' => 'https://dicoding.com/certificates/JMZV106VRXN9'
        ]);
        \App\Models\Certificate::create([
            'name' => 'Dasar Javascript',
            'issuer' => 'Dicoding Indonesia',
            'image_path' => 'certificates/dicoding-javascript.jpg',
            'credential_link' => 'https://dicoding.com/certificates/07Z68EE5YXQR'
        ]);
        \App\Models\Certificate::create([
            'name' => 'Dasar Query SQL',
            'issuer' => 'Dicoding Indonesia',
            'image_path' => 'certificates/dicoding-sql.jpg',
            'credential_link' => 'https://dicoding.com/certificates/MRZMLJ8RNXYQ'
        ]);
        \App\Models\Certificate::create([
            'name' => 'Piagam Medali Emas',
            'issuer' => 'Presmanesia x Gemanesia',
            'image_path' => 'certificates/ksn-emas.jpg',
            'credential_link' => 'https://app.puskanas.id/#piaghappyQm5vWlNsTWVGTDYraVJWUTJSczRSQT09'
        ]);

        \App\Models\Publication::create([
            'title' => 'IMPLEMENTASI ALGORITMA RULE-BASED DAN CLUSTERING UNTUK APLIKASI PERAWATAN MOTOR MATIK ADAPTIF “MOTOCARE”',
            'journal' => 'Information System Journal (INFOS)',
            'sinta_rank' => 'SINTA 4',
            'year' => 2025,
            'link' => 'https://doi.org/10.24076/infosjournal.2025v8i02.2365'
        ]);
    }
}
