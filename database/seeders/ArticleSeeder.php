<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $authorId = $admin ? $admin->id : null;
        $authorName = $admin ? $admin->name : 'Ustadz Admin TPQ';

        $articles = [
            [
                'title' => "Kilas Balik Sejarah Berdirinya TPQ Mushalla Al-Muttaqin: Meniti Langkah Membina Generasi Qur'ani",
                'slug' => 'sejarah-berdirinya-tpq-mushalla-al-muttaqin',
                'category' => 'Sejarah & Profil',
                'excerpt' => 'Berawal dari halaqah kecil di teras Mushalla Al-Muttaqin dengan segelintir santri, kini berkembang menjadi lembaga pendidikan Al-Qur\'an terpadu dengan metode tartil modern.',
                'content' => "Bismillahirrohmanirrohim.

Pendidikan Al-Qur'an sejak usia dini adalah pondasi terpenting dalam pembentukan akhlak anak kaum muslimin. TPQ Mushalla Al-Muttaqin berawal dari keprihatinan para tokoh masyarakat dan pengurus mushalla terhadap pentingnya wadah belajar membaca Al-Qur'an yang terstruktur, menyenangkan, dan berkesinambungan bagi putra-putri lingkungan sekitar.

Pada awalnya, kegiatan mengaji hanya diadakan secara sederhana setiap ba'da Maghrib di selasar mushalla, di mana beberapa anak diajarkan membaca Iqro dan melafalkan doa-doa harian oleh para ustadz secara sukarela. Dengan berjalannya waktu dan tingginya antusiasme para orang tua wali santri, dibentuklah struktur kepengurusan resmi Taman Pendidikan Al-Qur'an (TPQ) yang mengadopsi standar Badan Koordinasi TPQ (BKS).

Kini, TPQ Mushalla Al-Muttaqin membina puluhan santri dari tingkatan TPA (Iqro dasar), Tahsin (pemantapan tajwid dan makharijul huruf), hingga program unggulan Tahfidz Juz 'Amma (Juz 30). Dilengkapi dengan sistem presensi QR Code dan portal nilai rapor digital, kami bertekad terus melahirkan generasi pecinta Al-Qur'an yang cerdas, tawadhu', dan berakhlak mulia.",
                'cover_image' => null, // fallback to hero image
                'author_id' => $authorId,
                'author_name' => $authorName,
                'is_published' => true,
                'published_at' => now()->subDays(15),
                'views_count' => 142,
            ],
            [
                'title' => 'Semarak Rihlah & Didikan Subuh Berjamaah Santri TPQ: Mengasah Kemandirian dan Adab',
                'slug' => 'semarak-rihlah-dan-didikan-subuh-berjamaah-santri',
                'category' => 'Kegiatan TPQ',
                'excerpt' => 'Keseruan kegiatan outdoor learning dan didikan subuh ceria santri TPQ Mushalla Al-Muttaqin yang melatih adab berjamaah, hafalan ayat, dan kebersamaan antar santri.',
                'content' => "Alhamdulillah, pada akhir pekan lalu TPQ Mushalla Al-Muttaqin menyelenggarakan kegiatan Didikan Subuh Gabungan yang dilanjutkan dengan agenda Rihlah Tadabbur Alam santri.

Kegiatan diawali dengan Shalat Subuh berjamaah di mushalla, pembacaan zikir pagi bersama, serta penampilan kultum singkat oleh perwakilan santri kelas Tahsin. Acara ini bertujuan melatih rasa percaya diri anak-anak untuk berani berbicara di depan umum dan mempraktikkan ilmu keislaman yang dipelajari di kelas.

Setelah sarapan bersama dengan menu sehat yang disiapkan oleh para wali santri, anak-anak diajak mengikuti kuis sambung ayat interaktif dan aneka permainan edukatif di halaman mushalla. Suasana penuh tawa dan kehangatan terlihat jelas di raut wajah para santri cilik kita.

Semoga kegiatan positif semacam ini terus memupuk rasa cinta santri kepada rumah Allah dan menguatkan ikatan ukhuwah islamiyah di antara mereka sejak belia.",
                'cover_image' => null,
                'author_id' => $authorId,
                'author_name' => $authorName,
                'is_published' => true,
                'published_at' => now()->subDays(7),
                'views_count' => 98,
            ],
            [
                'title' => 'Alhamdulillah! 14 Santri Berhasil Lulus Tasmi\' Tahfidz Juz 30 pada Ujian Evaluasi Berkala',
                'slug' => 'alhamdulillah-14-santri-lulus-tasmi-tahfidz-juz-30',
                'category' => 'Prestasi Santri',
                'excerpt' => 'Rasa syukur dan haru menyelimuti acara wisuda tasmi\' sekali duduk santri kelas Tahfidz TPQ Mushalla Al-Muttaqin disaksikan langsung para ustadz dan orang tua.',
                'content' => "Segala puji bagi Allah Subhanahu wa Ta'ala. Sebanyak 14 santri program unggulan Tahfidz TPQ Mushalla Al-Muttaqin berhasil menuntaskan ujian Tasmi' Juz 30 (Juz 'Amma) sekali duduk dengan predikat Mumtaz (Sangat Baik).

Ujian tasmi' ini dilaksanakan dengan menyimak kelancaran tartil, kesempurnaan makharijul huruf, serta ketepatan kaidah ilmu tajwid dari surat An-Naba' hingga surat An-Nas. Para penguji yang terdiri dari dewan ustadz memberikan apresiasi tinggi atas perjuangan santri yang gigih muraja'ah baik di rumah maupun di mushalla.

Air mata haru para orang tua tidak terbendung saat prosesi pemasangan mahkota simbolis dan doa bersama dipanjatkan. Semoga hafalan yang telah terpatri di dada menjadi syafaat dan pelindung di yaumil akhir, serta menjadi pemacu semangat bagi adik-adik santri lainnya untuk turut mencintai kalamullah.",
                'cover_image' => null,
                'author_id' => $authorId,
                'author_name' => $authorName,
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'views_count' => 215,
            ],
            [
                'title' => 'Membiasakan Senyum, Salam, dan Adab Memuliakan Mushaf Al-Qur\'an Sejak Dini',
                'slug' => 'adab-memuliakan-mushaf-al-quran-sejak-dini',
                'category' => 'Kisah & Hikmah',
                'excerpt' => 'Pentingnya mengiringi kepandaian membaca huruf hijaiyah dengan adab luhur: cara memegang Al-Qur\'an, bersuci, dan sopan santun kepada orang tua serta guru.',
                'content' => "Imam Malik rahimahullah pernah berpesan kepada seorang pemuda: 'Pelajarilah adab sebelum engkau mempelajari ilmu.' Nasihat agung inilah yang senantiasa menjadi ruh pembelajaran di TPQ Mushalla Al-Muttaqin.

Di TPQ, sebelum santri membuka jilid Iqro atau mushaf Al-Qur'an, para ustadz dan ustadzah selalu mengingatkan tentang pentingnya keadaan suci (berwudhu), meletakkan mushaf di tempat yang tinggi (tidak diletakkan di lantai), serta membacanya dengan tartil dan penuh kekhusyukan.

Tidak hanya adab terhadap Al-Qur'an, santri juga dibiasakan mengucap salam saat masuk mushalla, mencium tangan guru, serta saling menghormati antar teman. Dengan adab yang tertanam kokoh, ilmu Al-Qur'an yang mereka peroleh insya Allah akan membawa keberkahan dan memancarkan cahaya akhlakul karimah dalam kehidupan sehari-hari.",
                'cover_image' => null,
                'author_id' => $authorId,
                'author_name' => $authorName,
                'is_published' => true,
                'published_at' => now()->subDay(),
                'views_count' => 74,
            ],
        ];

        foreach ($articles as $data) {
            Article::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
