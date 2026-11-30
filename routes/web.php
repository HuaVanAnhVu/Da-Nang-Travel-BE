<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Xem trực tiếp giao diện mail kích hoạt tài khoản (mã 8 số)
Route::get('/preview-mail-xac-thuc', function () {
    return view('mail.xac_thuc_tai_khoan', [
        'data' => [
            'ho_va_ten'   => 'Nguyễn Văn An',
            'ma_xac_thuc' => '84920158',
        ]
    ]);
});

// Xem trực tiếp giao diện mail quên mật khẩu (mã 8 số)
Route::get('/preview-mail-quen-mat-khau', function () {
    return view('mail.quen_mat_khau', [
        'data' => [
            'ho_va_ten'   => 'Nguyễn Văn An',
            'ma_xac_thuc' => '71930248',
        ]
    ]);
});
