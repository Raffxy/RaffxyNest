<?php

$visualWorks = [
    [
        'title' => 'Lokomotif di Sore Hangat',
        'category' => 'Lokomotif',
        'location' => 'Area Stasiun',
        'image' => 'images/visual-works/lokomotif-sore.jpg',
        'caption' => 'Momen lokomotif lewat dengan cahaya sore yang bikin warna rangkaian terasa lebih hidup.',
    ],
    [
        'title' => 'Peron yang Mulai Sepi',
        'category' => 'Stasiun',
        'location' => 'Peron Lokal',
        'image' => 'images/visual-works/peron-sepi.jpg',
        'caption' => 'Suasana peron setelah ramai penumpang turun, tenang tapi masih menyimpan ritme perjalanan.',
    ],
    [
        'title' => 'Livery Spesial Melintas',
        'category' => 'Livery Spesial',
        'location' => 'Lintas Utama',
        'image' => 'images/visual-works/livery-spesial.jpg',
        'caption' => 'Rangkaian dengan livery spesial yang jadi incaran karena tampil beda dari biasanya.',
    ],
    [
        'title' => 'Trackside Pagi',
        'category' => 'Trackside',
        'location' => 'Pinggir Lintas',
        'image' => 'images/visual-works/trackside-pagi.jpg',
        'caption' => 'Komposisi trackside dengan garis rel, cahaya pagi, dan rasa menunggu momen yang pas.',
    ],
    [
        'title' => 'Night Shot di Emplasemen',
        'category' => 'Night Shot',
        'location' => 'Emplasemen',
        'image' => 'images/visual-works/night-shot.jpg',
        'caption' => 'Lampu stasiun dan pantulan bodi kereta bikin suasana malam terasa sinematik.',
    ],
    [
        'title' => 'Momen Keberangkatan',
        'category' => 'Momen',
        'location' => 'Jalur Keberangkatan',
        'image' => 'images/visual-works/momen-keberangkatan.jpg',
        'caption' => 'Detik ketika rangkaian mulai bergerak, selalu punya energi kecil yang menarik buat ditangkap.',
    ],
    [
        'title' => 'Detail Kabin dan Nomor',
        'category' => 'Lokomotif',
        'location' => 'Depo',
        'image' => 'images/visual-works/detail-kabin.jpg',
        'caption' => 'Detail kecil di lokomotif sering jadi penanda cerita dari unit yang sedang bertugas.',
    ],
    [
        'title' => 'Stasiun Saat Hujan',
        'category' => 'Stasiun',
        'location' => 'Hall Stasiun',
        'image' => 'images/visual-works/stasiun-hujan.jpg',
        'caption' => 'Hujan bikin suasana stasiun berubah pelan, lebih lembut dan reflektif.',
    ],
];

function visual_categories(): array
{
    return ['Semua', 'Lokomotif', 'Stasiun', 'Livery Spesial', 'Trackside', 'Night Shot', 'Momen'];
}
