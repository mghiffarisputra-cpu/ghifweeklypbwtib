<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beritas = [
            [
                'judul' => 'Spider-Man dan Malam Panjang di Queens',
                'slug' => 'spider-man-dan-malam-panjang-di-queens',
                'penulis' => 'Ghiffari',
                'konten' => <<<'KONTEN'
Langit Queens malam itu berwarna jingga gelap, sisa cahaya matahari yang tenggelam di balik gedung-gedung pencakar langit. Peter Parker melompat dari satu atap ke atap lain dengan gerakan lincah, jaring-jaring putih yang ia tembakkan menempel presisi di sudut beton. Di dalam tas ranselnya ada tumpukan buku kuliah dan kotak pizza yang hampir dingin, tapi Peter tahu malam ini ia tidak bisa pulang dulu.

Sirene meraung di kejauhan. Sebuah toko elektronik di sudut jalan sedang dirampok, dan tiga orang bertopeng sudah mengangkut barang ke dalam van hitam. Peter menempel di dinding tinggi tanpa suara, menghitung jumlah pelaku, lalu melompat. Dalam hitungan detik, jaring-jaring menahan tangan dan kaki mereka, sementara kamera pengawas merekam aksi cepat yang selalu membuat warga kota bertanya-tanya siapa sebenarnya manusia di balik topeng merah itu.

Setelah polisi datang, Peter duduk di tepi atap sambil melepas topengnya. Wajah mudanya terlihat lelah. Ia ingat pesan mendiang Paman Ben: dengan kekuatan besar datang tanggung jawab yang besar. Kalimat itu selalu terasa berat, terutama ketika nilai ujiannya menurun dan sahabatnya, Mary Jane, mulai curiga ia menyembunyikan sesuatu.

Malam belum berakhir. Di ujung kota, sebuah percikan listrik hijau menandakan kehadiran musuh lama yang selama ini bersembunyi. Peter menarik napas panjang, memakai kembali topengnya, lalu berkata pelan, "Baiklah, sepertinya tidur malam ini harus ditunda lagi." Ia mengayunkan tubuhnya ke dalam kegelapan kota, siap menghadapi apa pun yang menunggu di ujung jalan.
KONTEN,
            ],
            [
                'judul' => 'Iron Man: Ketika Teknologi Menjadi Perisai Terakhir',
                'slug' => 'iron-man-ketika-teknologi-menjadi-perisai-terakhir',
                'penulis' => 'Ghiffari',
                'konten' => <<<'KONTEN'
Di laboratorium bawah tanah miliknya, Tony Stark dikelilingi oleh layar hologram yang menampilkan berbagai skema baju besi. Suara musik keras bergema di ruangan, tetapi pikirannya jauh lebih berisik daripada musik itu. Serangan terbaru terhadap markas Stark Industries membuatnya sadar bahwa ancaman kali ini bukan sekadar teroris biasa, melainkan sesuatu yang jauh lebih terorganisir dan cerdas.

Tony menggeser panel hologram dengan tangannya. Armor Mark terbaru sudah siap: lebih ringan, lebih kuat, dan dilengkapi kecerdasan buatan yang bisa memprediksi pola serangan musuh dalam hitungan milidetik. JARVIS melaporkan bahwa ada energi aneh yang terdeteksi di sekitar pelabuhan tua. Tony menyeringai kecil, lalu berkata, "Kalau mereka ingin bermain dengan teknologi, mari kita lihat siapa yang lebih pintar."

Di pelabuhan, pertempuran pecah. Sinar repulsor menghancurkan drone musuh satu per satu, sementara sistem pertahanan otomatis armor menahan hujan tembakan. Namun di tengah kekacauan itu, Tony menemukan sesuatu yang membuatnya terdiam: sebuah inti reaktor yang menyerupai rancangannya sendiri. Seseorang telah mencuri teknologi Stark, dan orang itu pasti mengenalnya dengan sangat baik.

Kembali di laboratorium, Tony menatap cermin. Di balik baju besi yang tak terkalahkan, ia hanyalah manusia biasa yang penuh keraguan. Ia tahu teknologi tidak akan pernah cukup untuk menyelamatkan dunia tanpa keberanian untuk mengakui kesalahan dan memperbaikinya. Dengan menekan satu tombol, ia mengaktifkan protokol baru dan bersiap untuk pertarungan berikutnya.
KONTEN,
            ],
            [
                'judul' => 'Captain America dan Ujian Setia pada Prinsip',
                'slug' => 'captain-america-dan-ujian-setia-pada-prinsip',
                'penulis' => 'Redaksi',
                'konten' => <<<'KONTEN'
Steve Rogers berdiri di depan jendela markas Avengers, menatap kota yang sibuk di bawah sana. Perisai berbentuk lingkaran dengan bintang di tengahnya bersandar di dekat kursi. Sejak bangun dari tidur panjangnya, dunia telah berubah begitu cepat, tetapi ada satu hal yang tidak pernah berubah dalam diri Steve: keyakinannya bahwa kebenaran harus diperjuangkan, bahkan ketika semua orang memilih diam.

Malam itu, sebuah organisasi rahasia menawarkan informasi penting kepada tim. Mereka bersedia membantu menemukan lokasi markas musuh, tetapi dengan syarat yang melanggar prinsip kemanusiaan. Sebagian anggota tim tergoda oleh tawaran itu karena waktu semakin sempit. Steve menolaknya dengan tegas. "Kalau kita mengorbankan siapa pun untuk menang, maka kita sudah kalah sebelum bertarung," ujarnya mantap.

Steve memilih jalan yang lebih sulit: menyusup sendirian ke fasilitas musuh untuk membebaskan para tawanan sekaligus menghentikan rencana jahat mereka. Dengan perisainya yang memantulkan peluru dan kekuatan yang melampaui manusia biasa, ia bertarung dengan disiplin dan penuh perhitungan. Ia tidak pernah membiarkan amarah menguasai dirinya, karena baginya seorang pemimpin sejati adalah yang melindungi, bukan yang menakut-nakuti.

Ketika matahari terbit, Steve kembali bersama para tawanan yang selamat. Wajahnya penuh debu dan lecet, tetapi senyumnya tenang. Bagi Steve Rogers, menjadi Captain America bukan soal kostum atau kekuatan super, melainkan soal tetap menjadi dirinya sendiri ketika dunia meminta kita untuk berubah menjadi sesuatu yang bukan kita.
KONTEN,
            ],
            [
                'judul' => 'Thor: Petir di Atas Menara Avengers',
                'slug' => 'thor-petir-di-atas-menara-avengers',
                'penulis' => 'Redaksi',
                'konten' => <<<'KONTEN'
Awan badai bergulir cepat di atas kota ketika Thor mendarat di atap Menara Avengers. Palu Mjolnir bergetar di tangannya, seolah merasakan sesuatu yang tidak beres. Di kejauhan, cahaya biru aneh menyala di langit dan membentuk celah menuju dunia lain. Thor mengerutkan kening. Ia mengenali pola itu, dan ia tahu siapa yang berada di baliknya.

Loki, saudara angkatnya, berdiri di tengah pusaran energi dengan senyum penuh teka-teki. "Apakah kau merindukanku, Thor?" tanyanya. Loki mengklaim bahwa ia datang bukan untuk berperang, melainkan untuk memperingatkan tentang ancaman yang lebih besar. Namun Thor sudah terlalu sering tertipu untuk langsung percaya.

Ketika pasukan raksasa es tiba-tiba muncul dari celah tersebut, Thor langsung bertindak. Ia berputar di udara, memanggil badai, dan melemparkan Mjolnir ke tengah kerumunan musuh. Petir menyambar berkali-kali, menerangi langit malam seperti siang. Loki sempat ragu, lalu akhirnya memilih membantu saudaranya, membuktikan bahwa ikatan di antara mereka tidak sepenuhnya putus.

Setelah pertempuran usai, Thor duduk di tepi atap sambil menatap kota yang kembali tenang. Ia belajar bahwa kekuatan sejati seorang dewa bukanlah kemampuan menghancurkan, melainkan keberanian untuk melindungi mereka yang lemah. Sambil tersenyum, ia berkata, "Di Asgard atau di Bumi, selama masih ada yang perlu dilindungi, petir akan selalu siap menyambar."
KONTEN,
            ],
            [
                'judul' => 'Hulk dan Rahasia Ketenangan Bruce Banner',
                'slug' => 'hulk-dan-rahasia-ketenangan-bruce-banner',
                'penulis' => 'Ghiffari',
                'konten' => <<<'KONTEN'
Bruce Banner duduk bersila di sebuah ruang meditasi sederhana yang ia bangun sendiri di sudut markas. Ia menarik napas perlahan, merasakan detak jantungnya yang tenang. Bertahun-tahun ia hidup dalam ketakutan akan amarahnya sendiri, tetapi kini ia mulai memahami bahwa Hulk bukanlah monster yang harus dibenci, melainkan bagian dari dirinya yang perlu dijaga.

Suatu hari, sebuah gempa susulan menghantam kota kecil di pinggiran. Tim penyelamat kesulitan menjangkau gedung yang runtuh karena jalannya tertutup puing-puing besar. Bruce tahu apa yang harus ia lakukan. Ia menatap teman-temannya, tersenyum tipis, lalu berkata, "Kalau kalian butuh yang besar, aku punya solusinya."

Perubahan itu terjadi dalam sekejap. Otot-ototnya membesar, kulitnya berubah hijau, dan Hulk mengaum keras hingga menggetarkan tanah. Dengan tangannya yang raksasa, ia mengangkat bongkahan beton yang tidak mungkin diangkat oleh puluhan orang sekaligus. Warga yang tadinya ketakutan justru bersorak ketika Hulk dengan hati-hati meletakkan puing di tempat aman dan membantu mengeluarkan korban yang terjebak.

Setelah semuanya selesai, Hulk duduk di pinggir jalan sambil memegang sekuntum bunga kecil yang ia temukan di sela reruntuhan. Anak-anak mendekatinya dengan berani dan meminta tanda tangan. Bruce, yang kembali ke wujud manusianya beberapa jam kemudian, tersenyum membaca cerita itu di berita. Ia akhirnya sadar, kemarahan yang dulu ia takuti bisa diubah menjadi kekuatan yang menyelamatkan banyak nyawa.
KONTEN,
            ],
            [
                'judul' => 'Black Widow: Misi Senyap di Balik Layar',
                'slug' => 'black-widow-misi-senyap-di-balik-layar',
                'penulis' => 'Redaksi',
                'konten' => <<<'KONTEN'
Natasha Romanoff tidak pernah suka menjadi pusat perhatian. Di pesta amal mewah di pusat kota, ia berbaur dengan gaun hitam elegan dan senyum yang sempurna. Siapa sangka, di balik penampilannya yang tenang, ia sedang mengawasi seorang pengusaha yang diduga mendanai kelompok penjahat internasional.

Dengan gerakan yang hampir tak terlihat, Natasha menyalin data dari ponsel target ke perangkat kecil di dalam kalungnya. Ketika salah satu pengawal menyadarinya, ia tidak panik. Dalam hitungan detik, ia melumpuhkan lawan-lawannya dengan gerakan bela diri yang efisien, tanpa suara yang berisik dan tanpa meninggalkan jejak yang jelas.

Di atap gedung seberang, Clint Barton menunggu dengan busur di tangannya. "Kau selalu membuatku menunggu," candanya melalui komunikator. Natasha tersenyum kecil. "Kau tahu aku suka bekerja dengan gaya," balasnya. Dari tempat persembunyiannya, ia berhasil mengirimkan data yang membongkar seluruh jaringan musuh kepada pihak berwenang.

Malam itu, Natasha kembali ke markas tanpa sorakan atau pujian. Ia duduk sendirian sambil membaca laporan misi yang berhasil. Baginya, kemenangan terbaik adalah kemenangan yang tidak perlu diketahui dunia. Ia adalah bayangan yang melindungi cahaya, dan itu sudah cukup untuk membuatnya bangga.
KONTEN,
            ],
            [
                'judul' => 'Doctor Strange dan Pecahnya Cermin Waktu',
                'slug' => 'doctor-strange-dan-pecahnya-cermin-waktu',
                'penulis' => 'Ghiffari',
                'konten' => <<<'KONTEN'
Di Sanctum Sanctorum, Stephen Strange merasakan getaran aneh yang merambat melalui lantai kayu tua. Cermin-cermin di ruangan bergetar, dan bayangannya sendiri tampak bergerak sedikit lebih lambat dari dirinya. Ia segera mengaktifkan mantra pelindung. Sesuatu telah merobek tirai dimensi, dan retakan itu menuju ke jantung kota.

Dengan jubah merah melayang di belakangnya, Doctor Strange melangkah melalui portal yang berputar. Ia tiba di sebuah alun-alun yang tampak membeku dalam waktu. Orang-orang berhenti di tempatnya, dedaunan melayang tanpa jatuh, dan seekor burung merpati tertahan di udara. Di tengah alun-alun, sebuah pecahan cermin raksasa terapung dan memancarkan cahaya ungu.

Makhluk dari dimensi lain mulai merayap keluar dari pecahan itu. Strange mengangkat kedua tangannya, membentuk lingkaran cahaya emas di udara, lalu melancarkan mantra pengikat. Namun setiap kali ia menyerang, waktu di sekitarnya berputar mundur, membuat usahanya sia-sia. Ia menyadari, ia tidak bisa melawan ancaman ini dengan kekuatan biasa.

Strange menutup matanya dan mengingat pelajaran dari Yang Agung: waktu bukanlah musuh, melainkan sekutu bagi mereka yang memahami alirannya. Ia mengubah mantra, bukan untuk menghancurkan pecahan itu, melainkan untuk menyembuhkannya. Cermin-cermin itu menyatu kembali, dan waktu di alun-alun kembali berjalan. Orang-orang melanjutkan langkah mereka tanpa sadar bahwa sedetik yang lalu dunia hampir hancur. Strange hanya tersenyum, lalu membuka portal pulang.
KONTEN,
            ],
            [
                'judul' => 'Black Panther: Penjaga Rahasia Wakanda',
                'slug' => 'black-panther-penjaga-rahasia-wakanda',
                'penulis' => 'Redaksi',
                'konten' => <<<'KONTEN'
Di bawah langit Afrika yang cerah, Wakanda tampak seperti negeri yang damai dengan padang rumput luas dan desa-desa tradisional. Namun di balik gunung-gunung batu, tersembunyi kota masa depan yang dipenuhi teknologi vibranium. T'Challa berdiri di balkon istana, menatap kotanya dengan mata penuh kebanggaan sekaligus tanggung jawab yang berat.

Laporan datang dari perbatasan: sekelompok penyusup bersenjata mencoba mencuri vibranium dari tambang rahasia. T'Challa mengenakan kostum Black Panther, hitam pekat dengan garis-garis perak yang berkilau. Ia menyerap kekuatan setiap pukulan ke dalam kostumnya, lalu melepaskannya kembali dalam satu serangan dahsyat yang menjatuhkan lawan-lawannya.

Pertarungan berlangsung sengit, tetapi T'Challa tidak hanya mengandalkan kekuatan. Ia menggunakan kecerdasannya, memanfaatkan lingkungan sekitar untuk memecah konsentrasi musuh. Ketika pemimpin penyusup menawarkan kerja sama untuk menjual rahasia Wakanda, T'Challa menolaknya dengan tenang. "Wakanda bukan sekadar logam berharga," katanya. "Wakanda adalah rakyat yang telah mempercayakan masa depannya kepadaku."

Kembali ke istana, T'Challa melepas kostumnya dan bergabung dengan para tetua suku. Ia mendengarkan keluhan dan harapan mereka satu per satu. Sebagai raja sekaligus pelindung, ia tahu bahwa kekuatan sejati seorang pemimpin bukanlah kemampuan bertarung, melainkan kemampuan mendengar dan melayani rakyatnya dengan sepenuh hati.
KONTEN,
            ],
            [
                'judul' => 'Captain Marvel dan Cahaya di Ujung Galaksi',
                'slug' => 'captain-marvel-dan-cahaya-di-ujung-galaksi',
                'penulis' => 'Ghiffari',
                'konten' => <<<'KONTEN'
Carol Danvers melayang di ruang angkasa, dikelilingi bintang-bintang yang berkilau bagai permata di atas kain hitam raksasa. Energi kosmik mengalir dalam tubuhnya, membuatnya mampu terbang melampaui kecepatan cahaya. Sebuah sinyal darurat dari planet terpencil di ujung galaksi memanggilnya. Sebuah koloni kecil sedang terancam oleh armada perang alien yang kejam.

Carol tiba tepat waktu. Kapal-kapal musuh sudah mulai membombardir permukiman warga. Tanpa ragu, ia melesat ke tengah armada itu, menembus lambung kapal satu per satu dengan kekuatan energi fotokinetiknya. Cahaya keemasan memancar dari tubuhnya, menerangi kegelapan angkasa dan membuat para penyerang terpana.

Namun Carol tidak hanya menghancurkan. Setelah armada musuh mundur, ia turun ke permukaan planet dan membantu warga membangun kembali rumah mereka. Ia bermain dengan anak-anak dan mendengarkan cerita para tetua. Bagi Carol, menjadi pahlawan bukan hanya soal mengalahkan penjahat, tetapi juga soal memberikan harapan kepada mereka yang telah kehilangan segalanya.

Sebelum pergi, seorang anak perempuan kecil memberanikan diri bertanya, "Apakah kau akan kembali?" Carol berlutut di depannya dan tersenyum. "Selama masih ada yang membutuhkan bantuan, cahaya ini tidak akan pernah padam," jawabnya. Ia lalu melesat kembali ke angkasa, meninggalkan jejak cahaya yang indah di langit malam planet itu.
KONTEN,
            ],
            [
                'judul' => 'Avengers Berkumpul: Ancaman yang Datang dari Langit',
                'slug' => 'avengers-berkumpul-ancaman-yang-datang-dari-langit',
                'penulis' => 'Redaksi',
                'konten' => <<<'KONTEN'
Langit di atas New York tiba-tiba terbelah. Sebuah lubang raksasa berwarna biru menyala di atas awan, dan dari dalamnya mulai berjatuhan pasukan makhluk asing dengan kendaraan perang yang mengerikan. Kepanikan melanda jalan-jalan kota, sirene meraung, dan orang-orang berlarian mencari perlindungan.

Di Menara Avengers, Nick Fury memanggil semua anggota tim. "Ini bukan latihan," katanya singkat. Iron Man terbang lebih dulu, diikuti Thor yang menyeret badai petir di belakangnya. Captain America mengatur evakuasi warga, sementara Black Widow dan Hawkeye membersihkan jalan untuk tim penyelamat. Hulk menghantam kendaraan musuh dengan tinjunya, dan Spider-Man berayun di antara gedung-gedung untuk membantu warga yang terjebak.

Pertempuran berlangsung berjam-jam. Musuh terus berdatangan melalui portal yang semakin membesar. Iron Man menyadari bahwa satu-satunya cara menghentikan serangan adalah menutup portal dari dalam. Ia meminta bantuan Thor untuk memusatkan petir ke inti portal, sementara ia sendiri melesat masuk untuk meletakkan peluru nuklir yang sudah ia arahkan ke ruang musuh.

Ketika portal akhirnya tertutup, langit kembali cerah. Gedung-gedung rusak, jalanan penuh puing, tetapi kota itu masih berdiri. Para Avengers berkumpul di jalanan, wajah mereka kotor dan lelah, namun mata mereka bersinar. Mereka sadar bahwa mereka mungkin berbeda-beda, tetapi bersama-sama mereka adalah sebuah keluarga yang siap melindungi dunia sampai akhir.
KONTEN,
            ],
            [
                'judul' => 'Wolverine dan Jejak Cakar di Salju',
                'slug' => 'wolverine-dan-jejak-cakar-di-salju',
                'penulis' => 'Ghiffari',
                'konten' => <<<'KONTEN'
Salju turun tebal di sebuah pegunungan terpencil di Kanada. Sebuah kampus penelitian rahasia diam-diam menyimpan eksperimen berbahaya terhadap para mutan. Logan, yang dikenal sebagai Wolverine, berjalan sendirian menembus badai salju dengan mantel kulit cokelatnya. Luka-luka di tubuhnya menutup dengan cepat, tanda kemampuan regenerasinya yang luar biasa.

Di kampus itu, ia bertemu dengan sekelompok anak-anak yang ketakutan. Mereka dipaksa menjalani eksperimen yang menyakitkan. Amarah Logan memuncak. Ia menarik napas panjang, dan dua bilah logam runcing keluar dari punggung tangannya dengan bunyi khas. Dengan cakar adamantiumnya, ia menghancurkan pintu baja dan menyerang para penjaga dengan liar namun terarah.

Di tengah kekacauan, Logan menemukan Profesor Charles Xavier yang datang bersama beberapa anggota X-Men untuk membantu evakuasi. Charles menatap Logan dengan tenang. "Kemarahanmu bukanlah kelemahan, Logan," katanya. "Kau hanya perlu belajar mengendalikannya." Logan mendengus, tetapi diam-diam ia tahu bahwa kata-kata itu benar.

Setelah semua anak dievakuasi, Logan berdiri di luar kampus yang terbakar. Jejak kakinya dan cakar di salju perlahan tertutup salju baru. Logan bukan pahlawan yang sempurna. Ia kasar, keras kepala, dan sering menyendiri. Namun ketika ada yang tertindas, ia akan selalu datang untuk melindungi mereka, bahkan jika itu berarti melukai dirinya sendiri.
KONTEN,
            ],
            [
                'judul' => 'Batman: Detektif Kegelapan di Kota Gotham',
                'slug' => 'batman-detektif-kegelapan-di-kota-gotham',
                'penulis' => 'Redaksi',
                'konten' => <<<'KONTEN'
Hujan deras mengguyur Gotham City malam itu. Di puncak gedung-gedung tua, seekor bayangan hitam berjubah menunggu dengan sabar. Bruce Wayne mengenakan kostum Batman, melengkapi dirinya dengan perlengkapan canggih dan pikirannya yang tajam. Kota ini penuh dengan kejahatan, tetapi malam ini ada sesuatu yang berbeda. Sebuah teka-teki rumit telah ditinggalkan di TKP, ditandatangani oleh musuh lama yang tak pernah benar-benar hilang.

Batman menelusuri setiap petunjuk dengan cermat. Ia tidak terburu-buru. Baginya, kejahatan adalah sebuah teka-teki yang harus dipecahkan sebelum kekerasan menjadi pilihan terakhir. Di Batcave, Alfred menemaninya dengan secangkir teh hangat. "Tuan Wayne, apakah kau sudah makan?" tanya Alfred. Batman tersenyum kecil di balik topengnya. "Nanti, Alfred. Setelah kota ini tidur dengan aman."

Teka-teki itu membawanya ke sebuah gudang tua di pelabuhan. Di sana, sang penjahat sudah menyiapkan jebakan. Namun Batman sudah mengantisipasi segala kemungkinan. Dengan gerakan senyap dan bela diri yang terlatih, ia melumpuhkan semua anak buah penjahat itu. Ketika akhirnya ia berhadapan dengan otak di balik semua kekacauan ini, ia tidak membunuhnya. Ia menyerahkan penjahat itu ke pihak berwenang, karena Batman percaya pada keadilan, bukan balas dendam.

Menjelang subuh, Batman berdiri di atap gedung tertinggi Gotham, menatap matahari yang mulai terbit. Ia tahu perjuangannya tidak akan pernah selesai. Kejahatan akan selalu ada, tetapi selama ia masih mampu berdiri, Gotham akan memiliki pelindung. Ia adalah kegelapan yang berjaga, agar warga kota bisa hidup dalam terang.
KONTEN,
            ],
            [
                'judul' => 'Superman: Harapan di Tengah Kekacauan',
                'slug' => 'superman-harapan-di-tengah-kekacauan',
                'penulis' => 'Ghiffari',
                'konten' => <<<'KONTEN'
Sebuah gempa dahsyat mengguncang Metropolis. Gedung-gedung tinggi bergoyang, jembatan retak, dan ribuan orang terjebak di dalam bangunan yang mulai runtuh. Ketika semua orang berlari menjauh, seorang pria dengan jubah merah dan lambang berbentuk huruf S di dadanya terbang menuju pusat bencana.

Clark Kent, yang dikenal dunia sebagai Superman, menggunakan kekuatan supernya untuk menahan pilar beton yang akan menimpa sebuah sekolah. Matanya memancarkan panas laser untuk memotong bagian bangunan yang menghalangi jalan keluar. Dengan kecepatan kilat, ia memindahkan anak-anak satu per satu ke tempat aman sebelum bangunan itu benar-benar ambruk.

Di tengah reruntuhan, seorang anak laki-laki menangis karena ibunya masih tertimbun. Superman menghampirinya, mengangkat reruntuhan dengan hati-hati, dan berhasil menyelamatkan wanita itu. Anak itu memeluk Superman dengan erat. "Terima kasih, Superman," katanya. Superman tersenyum hangat, "Aku hanya melakukan apa yang bisa aku lakukan."

Kembali di kantor Daily Planet, Clark menulis artikel tentang harapan. Ia tahu kekuatannya memang luar biasa, tetapi yang paling ia ingin tanamkan dalam hati orang-orang adalah keyakinan bahwa kebaikan selalu layak diperjuangkan. Bagi Superman, kekuatan terbesarnya bukanlah kemampuan terbang atau mengangkat gunung, melainkan harapan yang ia berikan kepada dunia.
KONTEN,
            ],
            [
                'judul' => 'Tim Superhero dan Pelajaran tentang Kerja Sama',
                'slug' => 'tim-superhero-dan-pelajaran-tentang-kerja-sama',
                'penulis' => 'Redaksi',
                'konten' => <<<'KONTEN'
Di sebuah ruang latihan rahasia, para pahlawan dari berbagai penjuru dunia berkumpul. Ada yang bisa terbang, ada yang berlari secepat kilat, ada pula yang tidak memiliki kekuatan super sama sekali namun memiliki kecerdasan dan keberanian luar biasa. Mereka berasal dari latar belakang yang berbeda, dengan ego dan cara kerja masing-masing. Latihan hari itu adalah misi simulasi: menyelamatkan sebuah kota dari ancaman badai besar.

Awalnya, semuanya berantakan. Ada yang bertindak sendiri-sendiri, ada yang saling menyalahkan ketika rencana gagal. Kota simulasi itu hampir hancur karena mereka tidak bisa bekerja sama. Instruktur mereka, seorang pahlawan veteran, hanya tersenyum dan berkata, "Kekuatan kalian tidak ada artinya jika kalian tidak saling percaya."

Mereka pun duduk bersama, mendengarkan satu sama lain, dan menyusun strategi baru. Saat simulasi diulang, semuanya berjalan berbeda. Yang cepat membantu yang lambat, yang kuat melindungi yang lemah, dan yang cerdas memandu jalannya misi. Kota itu berhasil diselamatkan tanpa satu pun korban. Mereka bersorak dan saling menepuk punggung.

Instruktur veteran itu berkata di akhir latihan, "Ingatlah, kalian tidak harus menjadi yang terkuat untuk menjadi pahlawan. Yang terpenting adalah mau bekerja sama dan peduli kepada sesama." Para pahlawan itu pulang dengan satu pelajaran berharga: kekuatan sejati bukanlah tentang menjadi hebat sendirian, melainkan tentang menjadi lebih baik bersama-sama.
KONTEN,
            ],
        ];

        foreach ($beritas as $index => $data) {
            $berita = Berita::firstOrNew(['slug' => $data['slug']]);

            $berita->judul = $data['judul'];
            $berita->penulis = $data['penulis'];
            $berita->konten = $data['konten'];

            if (! $berita->exists) {
                $berita->created_at = now()->subDays($index * 2);
            }

            $berita->save();
        }
    }
}
