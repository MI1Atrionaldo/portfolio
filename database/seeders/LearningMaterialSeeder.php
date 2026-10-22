<?php

namespace Database\Seeders;

use App\Models\LearningMaterial;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class LearningMaterialSeeder extends Seeder
{
    public function run(): void
    {
        // ----------------------------------------------------
        // Materi 1: Huruf Hijaiyah & Makhorijul Huruf (TPA)
        // ----------------------------------------------------
        $m1 = LearningMaterial::create([
            'title' => 'Mengenal 28 Huruf Hijaiyah & Cara Pengucapannya yang Benar',
            'category' => 'Tahsin/Tajwid',
            'level' => 'TPA',
            'summary' => 'Belajar mengenal bentuk huruf hijaiyah mulai dari Alif sampai Ya serta tempat keluarnya bunyi huruf (makharijul huruf) secara ceria dan mudah diingat anak-anak.',
            'content' => "Assalamu'alaikum adik-adik santri yang sholeh dan sholehah! ✨\n\nAl-Qur'an diturunkan dalam bahasa Arab yang mulia. Agar kita fasih membaca firman Allah SWT, langkah pertama yang paling utama adalah mengenal 28 huruf hijaiyah:\n\nا ب ت ث ج ح خ د ذ ر ز س ش ص ض ط ظ ع غ ف ق ك ل م ن هـ و ي\n\nSetiap huruf memiliki tempat keluar bunyi yang disebut **Makharijul Huruf**, seperti:\n1. **Al-Jauf (Rongga Mulut & Tenggorokan):** Huruf mad (panjang) seperti Alif, Wawu, Ya.\n2. **Al-Halq (Tenggorokan):** Huruf hamzah (ء), ha (هـ), 'ain (ع), ha (ح), ghoin (غ), kho (خ).\n3. **Al-Lisan (Lidah):** Huruf qof (ق), kaf (ك), jim (ج), syin (ش), dan lainnya.\n4. **Asy-Syafatain (Dua Bibir):** Huruf ba (ب), mim (م), wawu (و), fa (ف).\n\nYuk hafalkan bersama Ustadz dan Ustadzah di kelas halaqah TPQ Mushalla Al-Muttaqin!",
            'media_type' => 'article',
            'external_url' => 'https://www.youtube.com/watch?v=kYV3Vl6n0qI',
            'badge_icon' => 'bx-font-family',
            'color_theme' => 'emerald',
            'views_count' => 45,
            'is_active' => true,
        ]);

        $q1 = Quiz::create([
            'learning_material_id' => $m1->id,
            'title' => 'Kuis Ceria Hijaiyah: Tebak Huruf & Bunyinya ⭐',
            'description' => 'Ayo jawab 4 pertanyaan seru seputar huruf hijaiyah dan kumpulkan 3 Bintang Prestasimu!',
            'level' => 'TPA',
            'reward_stars' => 3,
            'is_active' => true,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q1->id,
            'question' => 'Berapa jumlah total huruf hijaiyah pokok dalam membaca Al-Qur\'an?',
            'arabic_text' => 'ا ب ت ث ج ح خ ... ي',
            'explanation' => 'Alhamdulillah tepat! Jumlah huruf hijaiyah pokok ada 28 huruf (atau 29 termasuk hamzah terpisah/lam alif).',
            'option_a' => '20 Huruf',
            'option_b' => '28 Huruf',
            'option_c' => '35 Huruf',
            'option_d' => '15 Huruf',
            'correct_answer' => 'B',
            'points' => 25,
            'order_num' => 1,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q1->id,
            'question' => 'Huruf apakah ini yang memiliki 1 titik di bawah?',
            'arabic_text' => 'ب',
            'explanation' => 'Benar sekali! Huruf "Ba" (ب) memiliki bentuk mangkuk dengan satu titik di bawahnya.',
            'option_a' => 'Huruf Ta (ت)',
            'option_b' => 'Huruf Nun (ن)',
            'option_c' => 'Huruf Ba (ب)',
            'option_d' => 'Huruf Tsa (ث)',
            'correct_answer' => 'C',
            'points' => 25,
            'order_num' => 2,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q1->id,
            'question' => 'Tanda baca garis satu di atas huruf yang menghasilkan bunyi vokal "A" disebut tanda baca...',
            'arabic_text' => 'َ  (Contoh: بَ = BA)',
            'explanation' => 'Hebat! Tanda baca di atas berbunyi "A" dinamakan Harakat Fathah.',
            'option_a' => 'Kasrah (bunyi I)',
            'option_b' => 'Fathah (bunyi A)',
            'option_c' => 'Dhammah (bunyi U)',
            'option_d' => 'Sukun (mati)',
            'correct_answer' => 'B',
            'points' => 25,
            'order_num' => 3,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q1->id,
            'question' => 'Huruf manakah di bawah ini yang dibaca dari dua bibir yang merapat (Asy-Syafatain)?',
            'arabic_text' => 'مَ - بَ',
            'explanation' => 'Masya Allah luar biasa! Huruf Mim (م) dan Ba (ب) keluar dari pertemuan dua bibir.',
            'option_a' => 'Huruf Mim (م) dan Ba (ب)',
            'option_b' => 'Huruf Kaf (ك) dan Qof (ق)',
            'option_c' => "Huruf 'Ain (ع) dan Ha (ح)",
            'option_d' => 'Huruf Dal (د) dan Dzal (ذ)',
            'correct_answer' => 'A',
            'points' => 25,
            'order_num' => 4,
        ]);

        // ----------------------------------------------------
        // Materi 2: Hukum Nun Sukun & Tanwin (Tahsin)
        // ----------------------------------------------------
        $m2 = LearningMaterial::create([
            'title' => 'Panduan Tajwid Cilik: Mengenal 4 Hukum Nun Mati & Tanwin',
            'category' => 'Tahsin/Tajwid',
            'level' => 'Tahsin',
            'summary' => 'Memahami hukum bacaan Idzhar, Idgham, Iqlab, dan Ikhfa ketika bertemu huruf-huruf hijaiyah dengan contoh bacaan yang jelas dan merdu.',
            'content' => "Tahukah adik-adik? Ilmu Tajwid adalah ilmu yang mempelajari tata cara membaca Al-Qur'an dengan benar, tartil, dan indah sebagaimana dicontohkan Rasulullah SAW.\n\nSalah satu hukum dasar terpenting adalah **Hukum Nun Sukun (نْ) atau Tanwin (ً ٍ ٌ)** yang terbagi menjadi 4 hukum:\n\n1. **Idzhar Halqi (Jelas & Terang):**\nBila Nun Mati/Tanwin bertemu 6 huruf tenggorokan: ء هـ ع ح غ خ. Dibaca jelas tanpa mendengung.\n\n2. **Idgham (Melebur/Memasukkan):**\nTerbagi dua: Idgham Bighunnah (dengung: ي ن م و) dan Idgham Bilaghunnah (tanpa dengung: ل ر).\n\n3. **Iqlab (Mengganti):**\nBila bertemu huruf Ba (ب), bunyi Nun/Tanwin berubah menjadi bunyi Mim samar (م) disertai dengung.\n\n4. **Ikhfa Haqiqi (Menyamarkan):**\nBila bertemu 15 huruf sisa (seperti ت ث ج د ذ ز س ش ص ض ط ظ ف ق ك). Dibaca samar dengan dengung yang indah.\n\nMari kita latih bacaan ayat kita setiap hari!",
            'media_type' => 'article',
            'external_url' => 'https://www.youtube.com/watch?v=kYV3Vl6n0qI',
            'badge_icon' => 'bx-microphone',
            'color_theme' => 'sky',
            'views_count' => 62,
            'is_active' => true,
        ]);

        $q2 = Quiz::create([
            'learning_material_id' => $m2->id,
            'title' => 'Tantangan Tajwid Cilik: Nun Mati & Tanwin ⭐',
            'description' => 'Uji pemahaman tajwidmu dan raih predikat Santri Mumtaz berhadiah bintang!',
            'level' => 'Tahsin',
            'reward_stars' => 3,
            'is_active' => true,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q2->id,
            'question' => 'Secara bahasa, arti dari kata "Idzhar" adalah...',
            'arabic_text' => 'إِظْهَارْ',
            'explanation' => 'Benar! Idzhar artinya jelas atau terang, dibaca tanpa dengung.',
            'option_a' => 'Samar-samar',
            'option_b' => 'Membalik / Mengganti',
            'option_c' => 'Jelas / Terang',
            'option_d' => 'Memasukkan',
            'correct_answer' => 'C',
            'points' => 25,
            'order_num' => 1,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q2->id,
            'question' => 'Huruf Idgham Bighunnah (memasukkan dengan mendengung) terangkum dalam kata...',
            'arabic_text' => 'ي - ن - م - و',
            'explanation' => 'Tepat sekali! Huruf Idgham Bighunnah ada 4 huruf yang disingkat "YANMU" (ي-ن-م-و).',
            'option_a' => 'YANMU (ي - ن - م - و)',
            'option_b' => 'LAMRA (ل - ر)',
            'option_c' => 'BA (ب)',
            'option_d' => 'QUTHBU JADIN (ق - ط - ب - ج - د)',
            'correct_answer' => 'A',
            'points' => 25,
            'order_num' => 2,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q2->id,
            'question' => 'Jika Nun Mati (نْ) bertemu dengan huruf Ba (ب), maka hukum bacaannya adalah...',
            'arabic_text' => 'مِنْ بَعْدِ  ->  MIM-BA\'DI',
            'explanation' => 'Masya Allah pintar! Hukumnya adalah Iqlab, di mana bunyi "N" berubah menjadi bunyi "M" samar.',
            'option_a' => 'Ikhfa',
            'option_b' => 'Idzhar',
            'option_c' => 'Iqlab',
            'option_d' => 'Qalqalah',
            'correct_answer' => 'C',
            'points' => 25,
            'order_num' => 3,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q2->id,
            'question' => 'Berapa jumlah huruf Ikhfa Haqiqi dalam ilmu tajwid?',
            'arabic_text' => 'ت ث ج د ذ ز س ش ص ض ط ظ ف ق ك',
            'explanation' => 'Alhamdulillah benar! Huruf Ikhfa Haqiqi berjumlah 15 huruf.',
            'option_a' => '6 Huruf',
            'option_b' => '4 Huruf',
            'option_c' => '15 Huruf',
            'option_d' => '28 Huruf',
            'correct_answer' => 'C',
            'points' => 25,
            'order_num' => 4,
        ]);

        // ----------------------------------------------------
        // Materi 3: Adab Menuntut Ilmu & Membaca Al-Qur'an (Semua)
        // ----------------------------------------------------
        $m3 = LearningMaterial::create([
            'title' => 'Adab Mulia Santri Sholeh: Sebelum & Sesudah Mengaji Al-Qur\'an',
            'category' => 'Adab & Doa',
            'level' => 'Semua',
            'summary' => 'Panduan akhlak santri: berwudhu sebelum menyentuh mushaf, membaca taawudz dan basmalah, serta doa pembuka belajar agar ilmu berkah.',
            'content' => "Al-Qur'an adalah kalamullah (firman Allah) yang suci. Sebelum kita membukanya, ada adab-adab mulia yang harus kita jaga:\n\n1. **Berwudhu & Bersuci:** Memastikan badan, pakaian, dan tempat belajar bersih dari hadats dan najis.\n2. **Duduk yang Rapi & Sopan:** Menghadap kiblat dengan penuh takzim di hadapan ustadz/ustadzah.\n3. **Membaca Ta'awudz & Basmalah:** Memohon perlindungan Allah dari godaan setan yang terkutuk.\n4. **Menyimak dengan Khusyuk:** Tidak bercanda atau bersuara keras yang mengganggu teman lain.\n5. **Berdoa Sebelum Belajar:**\n\nرَبِّ زِدْنِي عِلْمًا وَارْزُقْنِي فَهْمًا\n*\"Robbi zidnii 'ilman warzuqnii fahman\"*\n(Ya Allah, tambahkanlah kepadaku ilmu dan berilah aku pemahaman yang baik).\n\nSemoga adik-adik menjadi anak yang sholeh, berbakti kepada orang tua, dan cinta Al-Qur'an!",
            'media_type' => 'article',
            'badge_icon' => 'bx-heart',
            'color_theme' => 'rose',
            'views_count' => 88,
            'is_active' => true,
        ]);

        $q3 = Quiz::create([
            'learning_material_id' => $m3->id,
            'title' => 'Kuis Adab Santri Sholeh & Sholehah ⭐',
            'description' => 'Buktikan bahwa kamu adalah santri berakhlak mulia dan kumpulkan bintang ceriamu!',
            'level' => 'Semua',
            'reward_stars' => 3,
            'is_active' => true,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q3->id,
            'question' => 'Apa yang sebaiknya kita lakukan sebelum menyentuh dan membaca mushaf Al-Qur\'an?',
            'arabic_text' => 'لَا يَمَسُّهُ إِلَّا الْمُطَهَّرُونَ',
            'explanation' => 'Benar sekali! Sebaiknya kita berwudhu dan memastikan diri dalam keadaan suci dan bersih.',
            'option_a' => 'Langsung membaca sambil makan',
            'option_b' => 'Berwudhu terlebih dahulu',
            'option_c' => 'Bermain telepon genggam',
            'option_d' => 'Berlari-lari di mushalla',
            'correct_answer' => 'B',
            'points' => 25,
            'order_num' => 1,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q3->id,
            'question' => 'Lafadz "A\'udzu billahi minasy-syaithonir-rojiim" disebut dengan bacaan...',
            'arabic_text' => 'أَعُوذُ بِاللَّهِ مِنَ الشَّيْطَانِ الرَّجِيمِ',
            'explanation' => 'Tepat! Bacaan tersebut disebut Ta\'awudz (atau Isti\'adzah) untuk memohon perlindungan kepada Allah dari setan.',
            'option_a' => 'Hamdalah',
            'option_b' => 'Basmalah',
            'option_c' => 'Ta\'awudz',
            'option_d' => 'Takbir',
            'correct_answer' => 'C',
            'points' => 25,
            'order_num' => 2,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q3->id,
            'question' => 'Arti dari doa "Robbi zidnii \'ilman" adalah...',
            'arabic_text' => 'رَبِّ زِدْنِي عِلْمًا',
            'explanation' => 'Hebat! Artinya: Ya Tuhanku, tambahkanlah kepadaku ilmu pengetahuan.',
            'option_a' => 'Ya Allah, berilah aku mainan',
            'option_b' => 'Ya Allah, tambahkanlah ilmuku',
            'option_c' => 'Ya Allah, cepatkanlah waktu pulang',
            'option_d' => 'Ya Allah, ampunilah dosaku saja',
            'correct_answer' => 'B',
            'points' => 25,
            'order_num' => 3,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q3->id,
            'question' => 'Bagaimana sikap yang baik saat teman sedang setoran hafalan di hadapan Ustadz?',
            'arabic_text' => 'وَإِذَا قُرِئَ الْقُرْآنُ فَاسْتَمِعُوا لَهُ وَأَنصِتُوا',
            'explanation' => 'Alhamdulillah tepat! Mendengarkan dan tenang adalah adab mulia santri TPQ Mushalla Al-Muttaqin.',
            'option_a' => 'Mengajak teman lain mengobrol',
            'option_b' => 'Tenang, mendengarkan, atau menyimak Al-Qur\'an sendiri',
            'option_c' => 'Bercanda dan tertawa keras',
            'option_d' => 'Keluar masuk mushalla tanpa izin',
            'correct_answer' => 'B',
            'points' => 25,
            'order_num' => 4,
        ]);

        // ----------------------------------------------------
        // Materi 4: Kisah Nabi Yunus AS (Kisah Islami)
        // ----------------------------------------------------
        $m4 = LearningMaterial::create([
            'title' => 'Kisah Menakjubkan Nabi Yunus AS & Doa di Dalam Perut Ikan Paus',
            'category' => 'Kisah Islami',
            'level' => 'Semua',
            'summary' => 'Belajar kesabaran, taubat, dan mukjizat pertolongan Allah SWT ketika Nabi Yunus AS diselamatkan dari kegelapan samudra dan perut ikan nun.',
            'content' => "Nabi Yunus AS diutus oleh Allah SWT kepada kaum Ninawa untuk mengajak mereka menyembah Allah semata.\n\nNamun kaumnya keras kepala, hingga Nabi Yunus AS berlayar menaiki kapal. Di tengah laut, terjadi badai dahsyat. Atas kehendak Allah, Nabi Yunus AS melompat ke laut dan seketika ditelan oleh ikan paus besar (ikan Nun).\n\nDi dalam kegelapan perut ikan, kegelapan malam, dan kegelapan lautan, Nabi Yunus AS tidak putus asa. Beliau terus bertasbih dan berdoa kepada Allah:\n\nلَا إِلَٰهَ إِلَّا أَنْتَ سُبْحَانَكَ إِنِّي كُنْتُ مِنَ الظَّالِمِينَ\n*\"Laa ilaaha illaa anta subhaanaka innii kuntu minadh-dhoolimiin\"*\n(Tidak ada Tuhan selain Engkau. Maha Suci Engkau, sungguh aku termasuk orang-orang yang zalim).\n\nAllah mendengar doa tulus beliau! Ikan paus tersebut memuntahkan Nabi Yunus AS ke tepi pantai dengan selamat. Kisah ini mengajarkan kita untuk selalu berdzikir dan memohon pertolongan kepada Allah saat menghadapi kesulitan.",
            'media_type' => 'article',
            'badge_icon' => 'bxs-compass',
            'color_theme' => 'gold',
            'views_count' => 110,
            'is_active' => true,
        ]);

        $q4 = Quiz::create([
            'learning_material_id' => $m4->id,
            'title' => 'Kuis Kisah Nabi Yunus AS & Ikan Nun ⭐',
            'description' => 'Jawab 4 soal seru tentang petualangan dan mukjizat Nabi Yunus AS!',
            'level' => 'Semua',
            'reward_stars' => 3,
            'is_active' => true,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q4->id,
            'question' => 'Hewan apakah yang menelan Nabi Yunus AS atas perintah Allah SWT?',
            'arabic_text' => 'فَالْتَقَمَهُ الْحُوتُ وَهُوَ مُلِيمٌ',
            'explanation' => 'Benar sekali! Nabi Yunus AS ditelan oleh ikan besar (ikan paus / ikan Nun) tanpa terluka sedikitpun.',
            'option_a' => 'Ikan Hiu',
            'option_b' => 'Ikan Paus (Ikan Nun)',
            'option_c' => 'Burung Garuda',
            'option_d' => 'Buaya Laut',
            'correct_answer' => 'B',
            'points' => 25,
            'order_num' => 1,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q4->id,
            'question' => 'Apa yang dilakukan Nabi Yunus AS selama berada di dalam perut ikan paus?',
            'arabic_text' => 'لَا إِلَٰهَ إِلَّا أَنْتَ سُبْحَانَكَ...',
            'explanation' => 'Masya Allah tepat! Nabi Yunus AS senantiasa bertasbih, memohon ampun, dan berdoa kepada Allah SWT.',
            'option_a' => 'Tidur pulas',
            'option_b' => 'Menangis tanpa berdoa',
            'option_c' => 'Bertasbih dan memohon ampun kepada Allah',
            'option_d' => 'Marah-marah kepada ikan',
            'correct_answer' => 'C',
            'points' => 25,
            'order_num' => 2,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q4->id,
            'question' => 'Doa Nabi Yunus AS yang sangat mustajab diawali dengan kalimat...',
            'arabic_text' => 'لَا إِلَٰهَ إِلَّا أَنْتَ سُبْحَانَكَ',
            'explanation' => 'Hebat! Kalimat awalnya adalah "Laa ilaaha illaa anta subhaanaka".',
            'option_a' => 'Alhamdulillahi rabbil \'aalamiin',
            'option_b' => 'Laa ilaaha illaa anta subhaanaka',
            'option_c' => 'Astaghfirullahal \'adziim',
            'option_d' => 'Subhaanallah wal hamdulillah',
            'correct_answer' => 'B',
            'points' => 25,
            'order_num' => 3,
        ]);

        QuizQuestion::create([
            'quiz_id' => $q4->id,
            'question' => 'Pelajaran terpenting yang dapat kita petik dari kisah Nabi Yunus AS adalah...',
            'arabic_text' => 'إِنَّ مَعَ الْعُسْرِ يُسْرًا',
            'explanation' => 'Alhamdulillah benar! Kita harus selalu bersabar, bertaubat, dan yakin akan pertolongan Allah SWT di mana pun berada.',
            'option_a' => 'Selalu bersabar dan berdoa memohon pertolongan Allah',
            'option_b' => 'Tidak boleh naik perahu',
            'option_c' => 'Menghindari laut',
            'option_d' => 'Boleh marah saat menghadapi masalah',
            'correct_answer' => 'A',
            'points' => 25,
            'order_num' => 4,
        ]);
    }
}
