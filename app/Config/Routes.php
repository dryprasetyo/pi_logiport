<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\LogHistory;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');
$routes->get('/', 'Login::index');
$routes->get('logout', 'Login::logout');

$routes->post('Login/auth', 'Login::auth');

$routes->get('dashboard', 'LogHistory::view_dashboard', ['filter' => 'auth']);
$routes->get('posAntrian', 'LogHistory::index', ['filter' => 'auth']);
$routes->get('pos1', 'LogHistory::view_pos1', ['filter' => 'auth']) ;
$routes->get('pos2', 'LogHistory::view_pos2', ['filter' => 'auth']);
$routes->get('pos3', 'LogHistory::view_pos3', ['filter' => 'auth']);
$routes->get('pos4', 'LogHistory::view_pos4', ['filter' => 'auth']);
$routes->get('check1', 'LogHistory::view_checker1', ['filter' => 'auth']);
$routes->get('check2', 'LogHistory::view_checker2', ['filter' => 'auth']);
$routes->get('logPos', 'LogHistory::view_log_pos', ['filter' => 'auth']);
$routes->get('lap', 'LogHistory::view_rekap', ['filter' => 'auth']);
$routes->get('lap2', 'LogHistory::view_rekap_type', ['filter' => 'auth']);
$routes->get('gantiStatus', 'LogHistory::view_ganti_status');
$routes->get('detailType/(:any)', 'LogHistory::view_detail_type/$1', ['filter' => 'auth']);
$routes->get('detailProses/(:any)/(:any)', 'LogHistory::view_detail_proses/$1/$2', ['filter' => 'auth']);

$routes->post('LogHistory/simpan_antrian', 'LogHistory::simpan_antrian');
$routes->post('LogHistory/simpan_ganti_status', 'LogHistory::simpan_ganti_status');
$routes->post('LogHistory/check_in', 'LogHistory::checkin_pos');
$routes->post('LogHistory/check_out', 'LogHistory::checkout_pos');
$routes->post('LogHistory/scheck', 'LogHistory::start_check');
$routes->post('LogHistory/fcheck', 'LogHistory::finish_check');
$routes->post('LogHistory/keluar', 'LogHistory::keluar_bengkel');
$routes->post('LogHistory/mparkir', 'LogHistory::masuk_parkir');
$routes->post('LogHistory/kparkir', 'LogHistory::keluar_parkir');
$routes->post('LogHistory/tkeluar', 'LogHistory::keluar_pos');
$routes->post('delAntrian', 'LogHistory::hapus_antrian');
$routes->post('prosesRekap', 'LogHistory::proses_rekap');
$routes->post('prosesRekapRit', 'LogHistory::proses_rekap_rit');
$routes->post('prosesRekapTipe', 'LogHistory::proses_rekap_type');
$routes->post('detailType', 'LogHistory::detail_type');
$routes->post('prosesExcel', 'LogHistory::proses_excel');
$routes->post('showAll', 'LogHistory::show_all');
$routes->post('getNopol', 'LogHistory::get_nopol');
$routes->post('getTipe', 'LogHistory::get_tipe');

$routes->get('truck', 'Kendaraan::index', ['filter' => 'auth']);

$routes->post('detailKendaraan', 'Kendaraan::view_detail');
$routes->post('tambahKendaraan', 'Kendaraan::view_tambah');
$routes->post('simpanKendaraan', 'Kendaraan::simpan');

$routes->get('bengkel', 'Bengkel::index', ['filter' => 'auth']);
$routes->get('dashBengkel', 'Bengkel::view_dashboard', ['filter' => 'auth']);

$routes->post('bengkelDetail', 'Bengkel::view_detail');
$routes->post('v_BengkelCheckIn', 'Bengkel::v_checkin_bengkel');
$routes->post('s_BengkelCheckIn', 'Bengkel::s_checkin_bengkel');
$routes->post('v_BengkelMulai', 'Bengkel::v_mulai');
$routes->post('s_BengkelMulai', 'Bengkel::s_mulai');
$routes->post('v_BengkelSelesai', 'Bengkel::v_selesai');
$routes->post('s_BengkelSelesai', 'Bengkel::s_selesai');
$routes->post('v_BengkelUpdate', 'Bengkel::v_update_bkb');
$routes->post('s_BengkelUpdate', 'Bengkel::s_update_bkb');

