<?php

namespace Database\Seeders;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Enums\ThumbnailPreset;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', config('posyanducare.seed.admin_email'))->firstOrFail();

        $articles = [
            ['Membaca KMS: apa arti garis hijau, kuning, dan merah?', ArticleCategory::KmsGrowth, ThumbnailPreset::KmsChart, 12, ArticleStatus::Published,
                'KMS memperlihatkan arah pertumbuhan anak dari bulan ke bulan. Yang penting bukan satu titik, tetapi apakah garisnya naik.',
                '<p>Kartu Menuju Sehat (KMS) ada di dalam Buku KIA. Setiap bulan, berat badan anak yang ditimbang di Posyandu dicatat sebagai satu titik, lalu titik-titik itu disambung menjadi garis.</p><h2>Yang dibaca adalah arah garis, bukan satu titik</h2><ul><li><strong>Naik (N)</strong>: garis naik mengikuti lengkung pada grafik.</li><li><strong>Tidak naik (T)</strong>: garis mendatar atau turun.</li></ul><h2>Arti warna pada grafik</h2><ul><li><strong>Pita hijau</strong>: rentang berat badan yang diharapkan.</li><li><strong>Pita kuning</strong>: perlu perhatian.</li><li><strong>Garis merah</strong>: perlu segera dirujuk ke Puskesmas.</li></ul>',
                "Kementerian Kesehatan RI. Buku Kesehatan Ibu dan Anak (Buku KIA).\nPeraturan Menteri Kesehatan No. 2 Tahun 2020 tentang Standar Antropometri Anak.\nWHO. Child Growth Standards."],
            ['Isi Piringku untuk balita: porsi yang pas setiap kali makan', ArticleCategory::Nutrition, ThumbnailPreset::IsiPiringku, 20, ArticleStatus::Published,
                'Panduan sederhana menyusun piring makan anak: makanan pokok, lauk hewani, sayur, dan buah dalam porsi sesuai usia.',
                '<p>Isi Piringku membagi satu piring menjadi makanan pokok, lauk pauk, sayur, dan buah.</p><h2>Utamakan protein hewani</h2><p>Telur, ikan, dan ayam membantu pertumbuhan.</p>',
                "Kementerian Kesehatan RI. Pedoman Gizi Seimbang."],
            ['MPASI pertama: kapan mulai dan bagaimana teksturnya naik', ArticleCategory::Nutrition, ThumbnailPreset::Mpasi, 28, ArticleStatus::Published,
                'MPASI dimulai saat bayi berusia 6 bulan. Tekstur dinaikkan bertahap dari lumat, lembik, hingga makanan keluarga.',
                '<p>MPASI diberikan mulai usia 6 bulan sambil tetap menyusui.</p><h2>Tahapan tekstur</h2><ol><li>Lumat (6–8 bulan)</li><li>Lembik (9–11 bulan)</li><li>Makanan keluarga (12 bulan ke atas)</li></ol>',
                "Kementerian Kesehatan RI. Buku KIA.\nIDAI. Rekomendasi Praktik Pemberian Makan Berbasis Bukti."],
            ['Tahapan perkembangan anak 1–3 tahun yang perlu ibu amati', ArticleCategory::ChildDevelopment, ThumbnailPreset::ToyBlocks, 35, ArticleStatus::Published,
                'Dari berjalan sendiri hingga menyusun kalimat pendek. Catat kemampuan baru anak dan tanyakan ke petugas bila ragu.',
                '<p>Setiap anak berkembang dengan kecepatan berbeda.</p><h2>Yang dapat diamati</h2><ul><li>Berjalan sendiri</li><li>Menyebut beberapa kata</li><li>Menyusun kalimat pendek</li></ul>',
                "Kementerian Kesehatan RI. Buku KIA — Stimulasi, Deteksi, dan Intervensi Dini Tumbuh Kembang."],
            ['Mengapa anak perlu ditimbang setiap bulan meski terlihat sehat', ArticleCategory::KmsGrowth, ThumbnailPreset::Dacin, 42, ArticleStatus::Published,
                'Berat badan yang tidak naik sering tidak terlihat mata. Penimbangan rutin membantu masalah gizi ditemukan lebih awal.',
                '<p>Penimbangan rutin adalah cara paling sederhana memantau pertumbuhan.</p>',
                "Kementerian Kesehatan RI. Buku KIA."],
            ['Demam pada balita: kapan cukup dirawat di rumah, kapan ke fasilitas kesehatan', ArticleCategory::ChildHealth, ThumbnailPreset::Thermometer, 50, ArticleStatus::Published,
                'Kenali tanda bahaya yang membuat anak harus segera dibawa ke Puskesmas atau rumah sakit.',
                '<p>Demam adalah respons tubuh terhadap infeksi.</p><h2>Tanda bahaya</h2><ul><li>Kejang</li><li>Sulit bernapas</li><li>Tidak mau minum</li></ul>',
                "Kementerian Kesehatan RI. Buku KIA.\nIDAI. Demam pada Anak."],
            ['Cuci tangan pakai sabun: enam langkah yang bisa diajarkan sejak dini', ArticleCategory::ChildHealth, ThumbnailPreset::Handwash, 61, ArticleStatus::Published,
                'Kebiasaan sederhana yang mengurangi risiko diare dan infeksi saluran napas pada anak.',
                '<p>Cuci tangan pakai sabun di air mengalir selama 20 detik.</p>',
                "WHO. Hand Hygiene."],
            ['Bermain sambil belajar: stimulasi sederhana di rumah', ArticleCategory::ChildDevelopment, ThumbnailPreset::ToyBlocks, -2, ArticleStatus::Draft,
                'Ide permainan murah yang membantu perkembangan motorik dan bahasa anak.',
                '<p>Draf artikel tentang stimulasi di rumah.</p>',
                "Kementerian Kesehatan RI. Buku KIA."],
        ];

        foreach ($articles as [$title, $category, $preset, $daysAgo, $status, $excerpt, $content, $sources]) {
            $slug = Str::slug($title);
            $article = Article::query()->firstOrNew(['slug' => $slug]);
            $article->forceFill([
                'author_id' => $admin->id,
                'title' => $title,
                'slug' => $slug,
                'excerpt' => Str::limit($excerpt, 217),
                'content' => $content,
                'sources' => $sources,
                'category' => $category,
                'thumbnail_preset' => $preset,
                'status' => $status,
                'published_at' => today()->subDays($daysAgo),
            ])->save();
        }
    }
}
