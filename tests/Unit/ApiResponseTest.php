<?php

use App\Helpers\ApiResponse;
use Illuminate\Pagination\LengthAwarePaginator;

test('helper dapat membuat response sukses standar', function () {
    // 1. ARRANGE (Siapkan Data)
    $dataDummy = ['user_id' => 1, 'name' => 'Budi'];
    $pesan = 'Data berhasil diambil';

    // 2. ACT (Jalankan Helper)
    $response = ApiResponse::success($dataDummy, $pesan, 200);

    // 3. ASSERT (Cek Hasil)
    // Cek status code HTTP harus 200
    expect($response->getStatusCode())->toBe(200);

    // Cek isi body JSON
    $isiJson = $response->getData(true); // true = ubah jadi array

    expect($isiJson['success'])->toBeTrue(); // success harus true
    expect($isiJson['message'])->toBe($pesan); // pesan harus sama
    expect($isiJson['data'])->toBe($dataDummy); // data harus sama
});


test('helper dapat membuat response error', function () {
    // 1. ARRANGE
    $pesanError = 'Validasi Gagal';
    $detailError = ['email' => 'Email wajib diisi'];

    // 2. ACT
    // Kita simulasikan error 400 Bad Request
    $response = ApiResponse::error($pesanError, 400, $detailError);

    // 3. ASSERT
    expect($response->getStatusCode())->toBe(400);

    $isiJson = $response->getData(true);

    expect($isiJson['success'])->toBeFalse(); // success harus false
    expect($isiJson['message'])->toBe($pesanError);
    expect($isiJson['errors'])->toBe($detailError); // pastikan detail error muncul
});

test('helper otomatis memformat data pagination', function () {
    // 1. ARRANGE
    // Kita harus membuat objek Paginator palsu (mocking)
    // Seolah-olah kita punya 50 data, per halaman 10, sekarang halaman 1
    $dataPalsu = [['id' => 1], ['id' => 2]];
    $paginator = new LengthAwarePaginator(
        $dataPalsu, // items
        50,         // total data
        10,         // per page
        1,          // current page
        ['path' => '/api/test'] // url dummy
    );

    // 2. ACT
    $response = ApiResponse::success($paginator, 'List data');

    // 3. ASSERT
    $isiJson = $response->getData(true);

    // Pastikan 'data' isinya array murni (bukan objek paginator ribet)
    expect($isiJson['data'])->toBe($dataPalsu);

    // Pastikan ada key 'meta' yang berisi info halaman
    // Ini fitur "Magic" yang kita buat di helper sebelumnya
    expect($isiJson)->toHaveKey('meta');
    expect($isiJson['meta']['total'])->toBe(50);
    expect($isiJson['meta']['current_page'])->toBe(1);
});
