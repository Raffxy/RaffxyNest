<?php

$projects = [
    [
        'slug' => 'ppka-simulator',
        'name' => 'PPKA Simulator',
        'category' => 'Web Simulation',
        'group' => 'main',
        'status' => 'Sudah Bisa Dipakai',
        'year' => '2026',
        'tech_stack' => ['JavaScript', 'SVG', 'PHP Native', 'MySQL'],
        'short_description' => 'Website simulasi pengaturan perjalanan kereta dengan sistem sinyal, wesel, jadwal, audio announcement, dan alur operasi sederhana.',
        'overview' => 'PPKA Simulator dibuat sebagai simulasi panel sederhana untuk menggambarkan alur pengaturan perjalanan kereta, mulai dari sinyal, wesel, jadwal, hingga kondisi perjalanan di lintas tertentu.',
        'features' => ['Simulasi pergerakan kereta', 'Sistem sinyal', 'Sistem wesel', 'Jadwal kereta', 'Audio announcement', 'Score system', 'Time control', 'Deteksi konflik sederhana'],
        'note' => 'Project ini jadi salah satu project yang paling banyak gw kembangkan karena sistemnya bukan cuma tampilan, tapi juga butuh logika alur, jadwal, kondisi sinyal, dan interaksi antar elemen.',
        'roadmap' => ['Menambah map baru', 'Membuat UI panel lebih realistis', 'Menambah sistem jadwal yang lebih dinamis', 'Menambah audio otomatis yang lebih pintar'],
        'thumbnail' => 'images/projects/ppka-simulator/thumbnail.jpg',
        'screenshots' => [
            'images/projects/ppka-simulator/screenshot-1.jpg',
            'images/projects/ppka-simulator/screenshot-2.jpg',
            'images/projects/ppka-simulator/screenshot-3.jpg',
        ],
        'accent' => 'blue',
    ],
    [
        'slug' => 'warung-sembako',
        'name' => 'Website Warung Sembako',
        'category' => 'CRUD Website',
        'group' => 'main',
        'status' => 'Sudah Bisa Dipakai',
        'year' => '2026',
        'tech_stack' => ['PHP Native', 'MySQL', 'JavaScript', 'Tailwind CSS'],
        'short_description' => 'Website pemesanan barang warung dengan fitur katalog produk, form order, CRUD data, dan notifikasi pesanan.',
        'overview' => 'Website ini dibuat untuk membantu warung menampilkan produk secara rapi, menerima pesanan, dan mengelola data barang dengan alur yang sederhana.',
        'features' => ['Katalog produk', 'Form pemesanan', 'CRUD produk', 'Data pesanan', 'Notifikasi pesanan', 'Upload dan kompres gambar produk'],
        'note' => 'Project ini terasa dekat dengan kebutuhan harian karena fiturnya langsung berhubungan dengan proses jual beli yang sederhana tapi nyata.',
        'roadmap' => ['Merapikan dashboard admin', 'Menambah laporan transaksi', 'Membuat filter produk lebih lengkap', 'Menambah mode stok rendah'],
        'thumbnail' => 'images/projects/warung-sembako/thumbnail.jpg',
        'screenshots' => [
            'images/projects/warung-sembako/screenshot-1.jpg',
            'images/projects/warung-sembako/screenshot-2.jpg',
        ],
        'accent' => 'yellow',
    ],
    [
        'slug' => 'sistem-informasi-desa',
        'name' => 'Website Sistem Informasi Desa',
        'category' => 'Information System',
        'group' => 'main',
        'status' => 'Sudah Bisa Dipakai',
        'year' => '2026',
        'tech_stack' => ['PHP Native', 'MySQL', 'JavaScript', 'Tailwind CSS'],
        'short_description' => 'Website sistem informasi desa untuk menampilkan profil desa, berita, layanan, galeri, dan informasi masyarakat.',
        'overview' => 'Project ini dibuat sebagai website informasi publik agar profil desa, layanan, berita, dan galeri bisa diakses masyarakat dengan tampilan yang lebih terstruktur.',
        'features' => ['Profil desa', 'Berita desa', 'Layanan masyarakat', 'Galeri', 'Informasi publik', 'Admin content management'],
        'note' => 'Di project ini gw banyak belajar tentang menyusun konten informasi agar mudah dicari, bukan cuma membuat halaman yang terlihat bagus.',
        'roadmap' => ['Menambah kategori layanan', 'Merapikan sistem berita', 'Membuat pencarian informasi', 'Optimasi tampilan mobile'],
        'thumbnail' => 'images/projects/sistem-informasi-desa/thumbnail.jpg',
        'screenshots' => [
            'images/projects/sistem-informasi-desa/screenshot-1.jpg',
            'images/projects/sistem-informasi-desa/screenshot-2.jpg',
        ],
        'accent' => 'mint',
    ],
    [
        'slug' => 'raffxynest',
        'name' => 'RaffxyNest Personal Website',
        'category' => 'Personal Portfolio',
        'group' => 'main',
        'status' => 'Dalam Pengembangan',
        'year' => '2026',
        'tech_stack' => ['PHP Native', 'Tailwind CSS', 'JavaScript'],
        'short_description' => 'Website personal portfolio untuk menampilkan project web development, project lab, dan karya fotografi perkeretaapian.',
        'overview' => 'RaffxyNest dibuat sebagai rumah digital untuk mengumpulkan project yang sudah jadi, eksperimen yang masih berkembang, dan visual works yang punya cerita.',
        'features' => ['Personal profile', 'Project utama', 'Project lab', 'Project detail', 'Visual works gallery', 'Lightbox image preview'],
        'note' => 'Website ini bukan cuma halaman portfolio, tapi juga tempat buat ngelihat proses tumbuh dari project kecil, eksperimen, sampai karya yang lebih matang.',
        'roadmap' => ['Menambah admin panel di V2', 'Membuat data berbasis database', 'Menambah blog singkat', 'Menambah sistem manajemen galeri'],
        'thumbnail' => 'images/projects/raffxynest/thumbnail.jpg',
        'screenshots' => [
            'images/projects/raffxynest/screenshot-1.jpg',
            'images/projects/raffxynest/screenshot-2.jpg',
        ],
        'accent' => 'coral',
    ],
    [
        'slug' => 'flowfinance',
        'name' => 'FlowFinance',
        'category' => 'Finance Experiment',
        'group' => 'lab',
        'status' => 'Dalam Pengembangan',
        'year' => '2026',
        'tech_stack' => ['PHP Native', 'JavaScript', 'Chart UI', 'MySQL Plan'],
        'short_description' => 'Eksperimen aplikasi pencatatan keuangan dengan fokus pada arus pemasukan, pengeluaran, dan ringkasan visual.',
        'overview' => 'FlowFinance dibuat sebagai eksperimen untuk memahami alur pencatatan uang yang lebih mudah dibaca, terutama dari sisi ringkasan dan kebiasaan transaksi.',
        'features' => ['Catatan pemasukan', 'Catatan pengeluaran', 'Ringkasan saldo', 'Kategori transaksi', 'Rencana chart bulanan'],
        'note' => 'Project ini masih butuh pengembangan di sisi validasi data dan penyajian chart supaya tidak cuma terlihat bagus, tapi juga benar-benar membantu membaca kondisi keuangan.',
        'roadmap' => ['Merapikan model kategori', 'Menambah chart bulanan', 'Menambah export data', 'Membuat validasi transaksi lebih kuat'],
        'thumbnail' => 'images/projects/project-lab/flowfinance.jpg',
        'screenshots' => [
            'images/projects/project-lab/flowfinance-1.jpg',
            'images/projects/project-lab/flowfinance-2.jpg',
        ],
        'accent' => 'mint',
    ],
    [
        'slug' => 'raff-laundry',
        'name' => 'Raff Laundry',
        'category' => 'Service System',
        'group' => 'lab',
        'status' => 'Butuh Perbaikan',
        'year' => '2026',
        'tech_stack' => ['PHP Native', 'MySQL', 'JavaScript'],
        'short_description' => 'Prototype sistem laundry untuk mencatat pesanan, status cucian, data pelanggan, dan estimasi layanan.',
        'overview' => 'Raff Laundry dibuat sebagai latihan membangun alur layanan dari pelanggan masuk, pesanan dicatat, status dipantau, sampai layanan selesai.',
        'features' => ['Data pelanggan', 'Input pesanan laundry', 'Status cucian', 'Estimasi biaya', 'Riwayat order'],
        'note' => 'Project ini menarik karena alurnya kelihatan sederhana, tapi saat dibuat ternyata butuh status dan detail transaksi yang cukup rapi.',
        'roadmap' => ['Memperbaiki struktur status', 'Merapikan UI transaksi', 'Menambah invoice sederhana', 'Membuat dashboard ringkasan'],
        'thumbnail' => 'images/projects/project-lab/raff-laundry.jpg',
        'screenshots' => [
            'images/projects/project-lab/raff-laundry-1.jpg',
            'images/projects/project-lab/raff-laundry-2.jpg',
        ],
        'accent' => 'blue',
    ],
    [
        'slug' => 'ai-tools-experiment',
        'name' => 'AI Tools Experiment',
        'category' => 'AI Experiment',
        'group' => 'lab',
        'status' => 'Eksperimen',
        'year' => '2026',
        'tech_stack' => ['JavaScript', 'Prompt Design', 'API Concept', 'UI Prototype'],
        'short_description' => 'Eksperimen kecil untuk mencoba ide tools berbasis AI, mulai dari UI prompt, output helper, sampai alur otomatisasi sederhana.',
        'overview' => 'AI Tools Experiment dipakai buat mengeksplor cara kerja tools berbasis AI dari sisi pengalaman pengguna, struktur input, dan hasil yang mudah dipakai.',
        'features' => ['Prompt input UI', 'Output preview', 'Template eksperimen', 'Konsep integrasi API', 'Catatan hasil percobaan'],
        'note' => 'Project ini masih area bermain dan belajar. Fokusnya bukan langsung sempurna, tapi memahami bagian mana yang bisa dibuat lebih berguna.',
        'roadmap' => ['Menentukan use case utama', 'Membuat sistem template', 'Menambah riwayat output', 'Menguji integrasi API nyata'],
        'thumbnail' => 'images/projects/project-lab/ai-tools.jpg',
        'screenshots' => [
            'images/projects/project-lab/ai-tools-1.jpg',
            'images/projects/project-lab/ai-tools-2.jpg',
        ],
        'accent' => 'coral',
    ],
    [
        'slug' => 'project-eksperimen-lainnya',
        'name' => 'Project Eksperimen Lainnya',
        'category' => 'Sandbox Project',
        'group' => 'lab',
        'status' => 'Prototype',
        'year' => '2026',
        'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'PHP Native'],
        'short_description' => 'Kumpulan eksperimen kecil untuk mencoba layout, komponen, interaksi, dan ide sistem sebelum dijadikan project yang lebih serius.',
        'overview' => 'Project ini menjadi ruang latihan untuk mencoba banyak hal kecil tanpa harus langsung memaksanya jadi produk final.',
        'features' => ['Eksperimen layout', 'Komponen UI', 'Interaksi JavaScript', 'Latihan struktur PHP', 'Catatan ide lanjutan'],
        'note' => 'Tidak semua eksperimen harus jadi project besar. Beberapa cukup jadi tempat latihan yang membantu project berikutnya jadi lebih matang.',
        'roadmap' => ['Memilah eksperimen yang layak dilanjutkan', 'Merapikan dokumentasi', 'Mengubah eksperimen terbaik menjadi mini project', 'Menambah preview hasil'],
        'thumbnail' => 'images/projects/project-lab/experiments.jpg',
        'screenshots' => [
            'images/projects/project-lab/experiments-1.jpg',
            'images/projects/project-lab/experiments-2.jpg',
        ],
        'accent' => 'yellow',
    ],
];

function all_projects(): array
{
    global $projects;

    return $projects;
}

function projects_by_group(string $group): array
{
    return array_values(array_filter(all_projects(), fn ($project) => $project['group'] === $group));
}

function find_project_by_slug(string $slug): ?array
{
    foreach (all_projects() as $project) {
        if ($project['slug'] === $slug) {
            return $project;
        }
    }

    return null;
}
