<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =======================================================================
// 1. ROUTE USER BIASA (FRONTEND)
// =======================================================================

// Home & Umum
$routes->get('/', 'Page::index');
$routes->get('/search', 'Page::search');

// Jadwal & Pendaftaran
$routes->get('/jadwal', 'Page::jadwal');
$routes->post('/jadwal/daftar/(:num)', 'Page::daftar/$1');
$routes->get('/jadwal/rekap/(:num)', 'Page::rekap/$1');

// Absensi
$routes->get('/absensi', 'Page::absensi');
$routes->get('/absensi/(:num)', 'Page::absensi/$1');
$routes->post('/absensi/kirim', 'Page::kirimAbsensi');

// Materi & Progress (LMS)
$routes->get('/materi', 'Page::materi');
$routes->get('/materi/detail/(:num)', 'Page::detailMateri/$1');
$routes->get('/materi/belajar/(:num)', 'Page::belajar/$1');
$routes->post('/materi/complete', 'Page::markComplete');

// Quiz
$routes->get('/quiz', 'Page::quiz');
$routes->get('/quiz/list/(:num)', 'Page::quizList/$1');
$routes->get('/quiz/pertemuan/(:num)', 'Page::mulaiQuiz/$1');
$routes->post('/quiz/submit', 'Page::submitQuiz');

// Profile & Lainnya
$routes->get('/profile', 'Page::profile');
$routes->get('/profile/edit', 'Page::editProfile');
$routes->post('/profile/update', 'Page::updateProfile');
$routes->get('/progres', 'Page::progres');
$routes->get('/peringkat', 'Page::peringkat');

// Utilitas & Auth
$routes->get('/reset-db', 'Page::resetProgress');
$routes->get('/logout', "\Myth\Auth\Controllers\AuthController::logout");


// =======================================================================
// 2. ROUTE KHUSUS ADMIN (BACKEND)
// =======================================================================
// Semua URL di dalam grup ini diawali dengan /admin
// Contoh: localhost:8080/admin/dashboard

$routes->group('admin', ['filter' => 'login'], function ($routes) {

    // Dashboard Admin
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('/', 'Admin::dashboard'); // Redirect /admin ke dashboard

    // --- MANAJEMEN JADWAL ---
    $routes->get('jadwal', 'Admin::jadwal');                    // Read (List)
    $routes->get('jadwal/create', 'Admin::jadwalCreate');       // Form Tambah
    $routes->post('jadwal/store', 'Admin::jadwalStore');        // Simpan Data Baru
    $routes->get('jadwal/edit/(:num)', 'Admin::jadwalEdit/$1');   // Form Edit
    $routes->post('jadwal/update/(:num)', 'Admin::jadwalUpdate/$1'); // Simpan Perubahan
    $routes->get('jadwal/delete/(:num)', 'Admin::jadwalDelete/$1'); // Hapus Data

    // --- MANAJEMEN MATERI ---
    $routes->get('materi', 'Admin::materi');                    // Read (List)
    $routes->get('materi/create', 'Admin::materiCreate');       // Form Tambah
    $routes->post('materi/store', 'Admin::materiStore');        // Simpan Data
    $routes->get('materi/edit/(:num)', 'Admin::materiEdit/$1');   // Form Edit
    $routes->post('materi/update/(:num)', 'Admin::materiUpdate/$1'); // Simpan Perubahan
    $routes->get('materi/delete/(:num)', 'Admin::materiDelete/$1'); // Hapus Data

    // --- MANAJEMEN PERTEMUAN (Detail Materi) ---
    $routes->get('pertemuan/(:num)', 'Admin::pertemuan/$1');           // List Pertemuan per Materi
    $routes->get('pertemuan/create/(:num)', 'Admin::pertemuanCreate/$1'); // Form Tambah
    $routes->post('pertemuan/store', 'Admin::pertemuanStore');         // Simpan
    $routes->get('pertemuan/edit/(:num)', 'Admin::pertemuanEdit/$1');   // Form Edit
    $routes->post('pertemuan/update/(:num)', 'Admin::pertemuanUpdate/$1'); // Simpan Perubahan
    $routes->get('pertemuan/delete/(:num)', 'Admin::pertemuanDelete/$1'); // Hapus Data

    // --- MANAJEMEN SOAL QUIZ (Detail Pertemuan) ---
    $routes->get('soal/(:num)', 'Admin::soal/$1');                     // List Soal per Pertemuan
    $routes->get('soal/create/(:num)', 'Admin::soalCreate/$1');        // Form Tambah
    $routes->post('soal/store', 'Admin::soalStore');                   // Simpan Baru
    $routes->get('soal/edit/(:num)', 'Admin::soalEdit/$1');            // Form Edit
    $routes->post('soal/update/(:num)', 'Admin::soalUpdate/$1');       // Simpan Perubahan
    $routes->get('soal/delete/(:num)', 'Admin::soalDelete/$1');        // Hapus Data

    // --- MANAJEMEN USER ---
    $routes->get('users', 'Admin::users');                     // Read (List User)
    $routes->get('users/create', 'Admin::userCreate');         // Form Tambah
    $routes->post('users/store', 'Admin::userStore');          // Simpan User Baru
    $routes->get('users/edit/(:num)', 'Admin::userEdit/$1');   // Form Edit
    $routes->post('users/update/(:num)', 'Admin::userUpdate/$1'); // Simpan Perubahan
    $routes->get('users/delete/(:num)', 'Admin::userDelete/$1');  // Hapus User

    // --- MANAJEMEN BERANDA (Home Edit) ---
    $routes->get('home', 'Admin::homeEdit');

    // URL aksi: localhost:8080/admin/home/update
    $routes->post('home/update', 'Admin::homeUpdate');
});