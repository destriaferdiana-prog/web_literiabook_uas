<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoBookSeeder extends Seeder
{
    public function run()
    {
        $users = $this->db->table('users')->where('role', 'user')->get()->getResultArray();

        $idByEmail = array_column($users, 'id', 'email');
        $idByKat   = array_column($this->db->table('categories')->get()->getResultArray(), 'id', 'slug');
        $cadangan  = isset($users[0]) ? (int) $users[0]['id'] : 0;

        // Format: judul, penulis, slug kategori, harga, stok, email penjual, deskripsi, gambar
        $buku = [
            // Anak
            ['Cerita Anak: Ayam', 'Nabila Anwar', 'anak', 45000, 8, 'destriaferdiana@gmail.com',
                'Buku cerita anak bergambar karya Nabila Anwar yang mengajak si kecil mengenal ayam dan kehidupannya lewat cerita sederhana dengan ilustrasi berwarna cerah. Bahasanya ringan sehingga mudah dipahami anak yang sedang belajar membaca. Buku ini dilengkapi aktivitas yang membuat anak ikut terlibat setelah selesai membaca. Cocok dibacakan orang tua sebelum tidur maupun dibaca sendiri oleh anak.',
                'img/galeri/Anak/Ayam.jpg'],
            ['Baba Jago Bermusik', 'Chitra Astriana & Veronica Winata', 'anak', 48000, 6, 'tria@gmail.com',
                'Bagian dari Seri Anak Cerdas yang mengangkat kecerdasan musikal lewat cerita Baba yang gemar bermusik bersama teman-temannya. Cerita disajikan dengan ilustrasi lucu dan bahasa yang akrab bagi anak. Lewat kisah ini anak diajak mengenali bakat bermusik dan menghargai bunyi di sekitarnya. Edisi ini dilengkapi bonus stiker.',
                'img/galeri/Anak/Baba.jpg'],
            ['Komik Aku Anak Pintar: Bumi', 'Ryu Ki-young', 'anak', 55000, 10, 'destriaferdiana@gmail.com',
                'Komik edukasi dari seri Komik Aku Anak Pintar yang mengenalkan anak pada ilmu tentang Bumi lewat cerita petualangan dan gambar yang seru. Materi sains disampaikan melalui dialog tokoh sehingga lebih mudah diingat. Buku ini cocok sebagai bacaan santai sekaligus bahan belajar di rumah. Ditulis oleh Ryu dan Ki-young dengan ilustrasi Kim Chang-ho.',
                'img/galeri/Anak/Bumi.jpg'],
            ['Seri Komik Anak Muslim: Yang Penting Jujur', 'Aruma Assegaf & Rendra M. Ridwan', 'anak', 42000, 9, 'tria@gmail.com',
                'Komik berwarna penuh dari Seri Komik Anak Muslim yang menekankan pentingnya berkata dan bertindak jujur dalam kehidupan sehari-hari. Tokoh-tokoh anak dalam cerita belajar menghargai kejujuran lebih dari sekadar menang. Pesan moral disampaikan dengan ringan tanpa menggurui. Cocok dibaca anak bersama keluarga.',
                'img/galeri/Anak/Jujur.jpg'],
            ['Mata dan Rahasia Pulau Gapi', 'Okky Madasari', 'anak', 65000, 5, 'destriaferdiana@gmail.com',
                'Novel anak karya Okky Madasari yang mengajak pembaca mengikuti petualangan seorang anak di sebuah pulau yang dikelilingi gunung dan alam yang indah. Ceritanya dikemas dengan ilustrasi bernuansa hangat yang mengundang rasa ingin tahu. Selain menghibur, kisah ini menumbuhkan keberanian dan kepedulian terhadap lingkungan sekitar. Cocok untuk pembaca anak dan remaja awal.',
                'img/galeri/Anak/Mata.jpg'],

            // Komik
            ['Muda Melek Keuangan', 'Febiansyah Afifuddin, CFP', 'komik', 58000, 7, 'tria@gmail.com',
                'Komik edukasi keuangan yang ditulis oleh perencana keuangan Febiansyah Afifuddin, CFP dengan ilustrasi Mantox Studio. Materinya mengenalkan cara mengatur uang dengan bahasa sehari-hari, seperti membedakan kebutuhan dan keinginan, menabung, dan menyusun rencana keuangan sederhana. Gaya komik membuat topik yang terasa rumit menjadi mudah diikuti. Cocok bagi pelajar, mahasiswa, dan pekerja muda yang baru belajar mengelola uang.',
                'img/galeri/Komik/muda melek keuangan.jpg'],
            ['Komik Puber Siapa Takut!', 'Nurhayati Pujiastuti', 'komik', 52000, 6, 'destriaferdiana@gmail.com',
                'Komik anak Islam yang membahas masa pubertas dengan cara yang ramah anak. Subjudulnya mengajak anak tetap taat dan bahagia saat memasuki masa aqil baligh. Perubahan tubuh dan perasaan dijelaskan lewat cerita bergambar sehingga tidak terasa canggung dibaca. Direkomendasikan untuk usia 9 tahun ke atas dan baik dibaca bersama orang tua.',
                'img/galeri/Komik/Puber.jpg'],
            ['Komik NextG: Pura-Pura Sakit', 'Tim Komik NextG', 'komik', 40000, 4, 'tria@gmail.com',
                'Komik anak dari seri Komik NextG dengan cerita utama Pura-Pura Sakit. Tokoh-tokohnya digambarkan dengan gaya manga yang ceria dan berwarna lembut. Kisahnya mengajak pembaca memikirkan akibat dari berpura-pura dan pentingnya bersikap apa adanya. Cocok sebagai bacaan ringan untuk anak dan remaja awal.',
                'img/galeri/Komik/pura pura sakit.jpg'],

            // Novel
            ['Cantik Itu Luka', 'Eka Kurniawan', 'novel', 115000, 5, 'destriaferdiana@gmail.com',
                'Novel pertama Eka Kurniawan yang menjadi salah satu karya sastra Indonesia modern paling dikenal. Ceritanya berpusat pada Dewi Ayu, perempuan keturunan Belanda yang hidup di kota fiktif Halimunda, beserta keluarganya dari masa kolonial hingga setelah kemerdekaan. Sejarah, cinta, kekerasan, dan unsur magis dijalin dengan gaya bercerita yang tajam dan penuh humor gelap. Novel ini telah diterjemahkan ke berbagai bahasa.',
                'img/galeri/Novel/Cantik Itu Luka.jpg'],
            ['Dilan: Dia adalah Dilanku Tahun 1990', 'Pidi Baiq', 'novel', 65000, 3, 'tria@gmail.com',
                'Novel romansa remaja karya Pidi Baiq yang berlatar Bandung tahun 1990. Kisah diceritakan lewat sudut pandang Milea, siswi pindahan yang bertemu Dilan, siswa SMA yang unik, humoris, dan berbeda dari anak lain. Dari pertemuan itu tumbuh kisah cinta yang manis dengan bahasa santai dan penuh kejutan. Edisi revisi ini cocok bagi pembaca yang menyukai cerita cinta masa SMA.',
                'img/galeri/Novel/Dilan.jpg'],
            ['Jejak Cinta Yang Tersembunyi', 'Claudia Alves', 'novel', 75000, 6, 'destriaferdiana@gmail.com',
                'Novel romansa karya Claudia Alves tentang perasaan yang lama disimpan dan jejak cinta yang perlahan terungkap. Sampulnya berilustrasi cat air yang lembut, sesuai dengan nuansa ceritanya yang hangat. Cocok dibaca di waktu santai oleh pembaca yang menyukai kisah cinta yang tenang dan menyentuh.',
                'img/galeri/Novel/Jejak Cinta.jpg'],
            ['He Was My First Love', 'Claudia Wilson', 'novel', 72000, 4, 'tria@gmail.com',
                'Novel romansa karya Claudia Wilson tentang kenangan cinta pertama yang selalu meninggalkan kesan mendalam. Cerita mengikuti perasaan tokohnya dari awal bertemu hingga belajar menerima apa yang terjadi. Sampul berwarna ungu dengan ilustrasi dua tokoh berpayung mencerminkan suasana cerita yang manis dan sedikit sendu. Cocok bagi pembaca yang menyukai cerita cinta remaja.',
                'img/galeri/Novel/My First Love.jpg'],
            ['Perjalanan Menuju Pulang', 'Lala Bohang & Lara Nuberg', 'novel', 89000, 5, 'destriaferdiana@gmail.com',
                'Buku karya Lala Bohang dan Lara Nuberg dengan subjudul Kisah Perempuan di Antara Ruang dan Waktu. Isinya mengajak pembaca merenungkan arti pulang, ingatan, dan perjalanan seorang perempuan menjalani hidupnya. Desain sampul bernuansa krem dengan benang merah menambah kesan puitis. Cocok bagi pembaca yang menyukai bacaan reflektif.',
                'img/galeri/Novel/Perjalanan Menuju Pulang.jpeg'],
            ['Pilih untuk Pulih', 'Sepiahara', 'novel', 78000, 7, 'tria@gmail.com',
                'Buku karya Sepiahara tentang perjalanan menerima diri dan memilih untuk pulih setelah masa-masa yang melelahkan. Bahasanya hangat dan tenang, dengan ilustrasi sampul yang menenangkan. Buku ini mengajak pembaca mengambil jeda, mengenali perasaan sendiri, dan melangkah pelan-pelan. Cocok dibaca saat membutuhkan teman bercerita.',
                'img/galeri/Novel/Pilih Pulih.jpg'],
            ['Pulang', 'Tere Liye', 'novel', 95000, 10, 'destriaferdiana@gmail.com',
                'Novel aksi dan drama karya Tere Liye tentang Bujang, seorang pemuda dari kampung di pedalaman yang tumbuh dalam dunia gelap shadow economy. Cerita menggabungkan pertarungan, persahabatan, dan pilihan-pilihan sulit tentang kesetiaan dan keluarga. Pertanyaan tentang ke mana seseorang akan kembali dan apa arti pulang yang sebenarnya mengalir sepanjang cerita. Sampulnya bernuansa kampung halaman yang hangat.',
                'img/galeri/Novel/Pulang.jpg'],
            ['Rinjani: Kulabuhkan Cita di Negeri Tirai Bambu', 'Nabila N. Harris', 'novel', 82000, 4, 'tria@gmail.com',
                'Novel inspiratif karya Nabila N. Harris dengan subjudul Kulabuhkan Cita di Negeri Tirai Bambu. Ceritanya tentang perjuangan mengejar cita-cita hingga ke negeri yang jauh, lengkap dengan tantangan dan pelajaran hidup. Pada sampulnya tertera pujian dari Gol A Gong yang menyebut setiap perjalanan adalah inspirasi. Cocok bagi pembaca yang menyukai cerita perjalanan dan semangat meraih mimpi.',
                'img/galeri/Novel/Rinjani.jpg'],
            ['Selamanya di Hatimu', 'Aaron Loeb', 'novel', 74000, 2, 'destriaferdiana@gmail.com',
                'Novel romansa karya Aaron Loeb tentang kebersamaan dan kenangan yang tetap tinggal meski waktu berlalu. Ilustrasi sampul berupa sepasang tokoh yang saling menggendong di padang hijau menggambarkan hangatnya kisah cinta di dalamnya. Cerita ditulis dengan gaya ringan sehingga nyaman dibaca sekali duduk. Cocok untuk penyuka cerita cinta yang manis.',
                'img/galeri/Novel/Selamanya di Hatimu.jpg'],
            ['Sendiri', 'Tere Liye', 'novel', 92000, 8, 'tria@gmail.com',
                'Novel karya Tere Liye yang mengajak pembaca merenungkan makna kesendirian dan perjalanan hidup. Sampulnya berhias ilustrasi burung putih yang melayang di atas gelombang, menggambarkan perasaan bebas sekaligus sepi. Ceritanya ditulis dengan bahasa yang mengalir sehingga mudah diikuti. Cocok untuk pembaca yang menyukai bacaan reflektif.',
                'img/galeri/Novel/Sendiri.jpg'],
            ['Surat untuk Senja', 'Soo Jin Ae', 'novel', 76000, 5, 'destriaferdiana@gmail.com',
                'Novel romansa karya Soo Jin Ae dengan suasana melankolis dan sentuhan senja. Cerita mengajak pembaca merasakan perasaan yang tidak sempat terucap, disampaikan lewat gaya tutur yang puitis. Sampulnya berwarna ungu dan merah muda dengan lampu jalan yang indah. Cocok bagi penyuka cerita cinta yang menyentuh.',
                'img/galeri/Novel/Senja.jpg'],

            // Pendidikan
            ['Agama dan Imajinasi', 'Haidar Bagir', 'pendidikan', 88000, 6, 'tria@gmail.com',
                'Karya Haidar Bagir dengan kata pengantar Fahruddin Faiz dan subjudul Menjelajahi Kedalaman dan Kelapangan Spiritual Islam. Buku ini mengajak pembaca memandang agama bukan hanya sebagai aturan, tetapi juga sebagai ruang untuk berimajinasi, merasakan, dan memahami makna. Cocok bagi mahasiswa dan pembaca umum yang tertarik pada pemikiran keislaman dan spiritualitas.',
                'img/galeri/Pendidkan/Agama&Imajinasi.jpg'],
            ['Pembimbing PAK: Pendidikan Agama Kristen', 'Edu Arto Silalahi', 'pendidikan', 68000, 5, 'destriaferdiana@gmail.com',
                'Buku panduan Pendidikan Agama Kristen karya Edu Arto Silalahi. Isinya membantu guru, pembimbing, dan pelajar memahami materi pembelajaran agama Kristen secara runtut. Sampulnya menampilkan Alkitab yang terbuka sebagai simbol ajaran yang dibahas. Dapat dipakai sebagai pegangan mengajar maupun bahan belajar mandiri.',
                'img/galeri/Pendidkan/Agama_Kristen.jpg'],
            ['Dasar-Dasar Logika Pemrograman Komputer', 'Aris Defiana, S.Kom.', 'pendidikan', 85000, 12, 'tria@gmail.com',
                'Buku karya Aris Defiana, S.Kom. untuk pemula yang ingin memahami cara berpikir seorang programmer. Isinya mengenalkan algoritma dan teknik memecah masalah menjadi langkah-langkah yang jelas sebelum menulis kode. Penjelasan yang runtut cocok untuk pelajar, mahasiswa, dan siapa pun yang baru belajar pemrograman. Menjadi bekal sebelum mempelajari bahasa pemrograman tertentu.',
                'img/galeri/Pendidkan/DasarDasarLogikaPemrogramanKomputer.jpg'],
            ['Pelajaran Agama Islam', 'Prof. Dr. Hamka', 'pendidikan', 79000, 7, 'destriaferdiana@gmail.com',
                'Karya Prof. Dr. Hamka dengan subjudul Hamka Berbicara tentang Rukun Iman. Buku ini membahas pokok-pokok keimanan dalam Islam dengan bahasa yang mudah dipahami. Pembaca diajak memahami dasar akidah secara tenang dan runtut. Cocok untuk pelajar, mahasiswa, dan pembaca umum.',
                'img/galeri/Pendidkan/PAI.jpg'],
            ['Agama untuk Peradaban', 'Komaruddin Hidayat', 'pendidikan', 90000, 5, 'destriaferdiana@gmail.com',
                'Karya Komaruddin Hidayat dengan subjudul Membumikan Etos Agama dalam Kehidupan. Buku ini membahas bagaimana nilai-nilai agama dapat menjadi dasar bagi kehidupan bermasyarakat yang beradab. Gagasannya disampaikan dengan bahasa yang jelas dan dekat dengan persoalan sehari-hari. Cocok bagi pembaca yang tertarik pada hubungan agama, budaya, dan kehidupan sosial.',
                'img/galeri/Pendidkan/Peradaban.jpg'],
            ['Psikologi Agama', 'Dr. Ajat Rukajat, M.M.Pd.', 'pendidikan', 84000, 6, 'tria@gmail.com',
                'Karya Dr. Ajat Rukajat, M.M.Pd. yang membahas hubungan antara jiwa manusia dan keyakinan beragama. Buku ini mengulas bagaimana pengalaman beragama dan spiritualitas dipahami melalui sudut pandang psikologi. Sampulnya bernuansa emas dengan ornamen islami. Cocok untuk mahasiswa dan pembaca yang mendalami psikologi maupun kajian agama.',
                'img/galeri/Pendidkan/Psikologi_Agama.jpg'],
        ];

        $baru        = 0;
        $diperbarui  = 0;
        $dilewat     = 0;

        foreach ($buku as $i => $b) {
            [$nama, $penulis, $slug, $harga, $stok, $email, $deskripsi, $gambar] = $b;

            $ada = $this->db->table('products')->where('nama_buku', $nama)->get()->getRowArray();

            // Buku sudah ada: perbarui deskripsi dan kondisi saja (harga dan stok tidak diubah)
            if ($ada !== null) {
                $this->db->table('products')->where('id', $ada['id'])->update([
                    'deskripsi'  => $deskripsi,
                    'kondisi'    => 'baru',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                $diperbarui++;
                continue;
            }

            $uid = (int) ($idByEmail[$email] ?? $cadangan);
            if ($uid === 0 || ! isset($idByKat[$slug])) {
                $dilewat++;
                continue;
            }

            $waktu = date('Y-m-d H:i:s', strtotime('-' . $i . ' days'));

            $this->db->table('products')->insert([
                'user_id'     => $uid,
                'category_id' => (int) $idByKat[$slug],
                'nama_buku'   => $nama,
                'penulis'     => $penulis,
                'gambar'      => $gambar,
                'harga'       => $harga,
                'deskripsi'   => $deskripsi,
                'stok'        => $stok,
                'kondisi'     => 'baru',
                'created_at'  => $waktu,
                'updated_at'  => $waktu,
            ]);
            $baru++;
        }

        echo "Buku ditambahkan: {$baru}, diperbarui: {$diperbarui}, dilewati: {$dilewat}\n";
    }
}