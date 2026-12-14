<?php

return [
    'boolean' => 'Kolom :attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi saat ini tidak sesuai.',
    'email' => 'Kolom :attribute harus berupa alamat email yang valid.',
    'image' => 'Kolom :attribute harus berupa gambar.',
    'max' => [
        'numeric' => 'Kolom :attribute tidak boleh lebih dari :max.',
        'file' => 'Ukuran :attribute tidak boleh lebih dari :max kilobita.',
        'string' => 'Kolom :attribute tidak boleh lebih dari :max karakter.',
    ],
    'min' => [
        'numeric' => 'Kolom :attribute minimal harus :min.',
        'file' => 'Ukuran :attribute minimal harus :min kilobita.',
        'string' => 'Kolom :attribute minimal harus :min karakter.',
    ],
    'numeric' => 'Kolom :attribute harus berupa angka.',
    'password' => [
        'letters' => 'Kolom :attribute harus mengandung setidaknya satu huruf.',
        'mixed' => 'Kolom :attribute harus mengandung huruf besar dan huruf kecil.',
        'numbers' => 'Kolom :attribute harus mengandung setidaknya satu angka.',
        'symbols' => 'Kolom :attribute harus mengandung setidaknya satu simbol.',
        'uncompromised' => ':attribute yang dimasukkan pernah bocor di kebocoran data. Silakan gunakan :attribute lain.',
    ],
    'required' => 'Kolom :attribute wajib diisi.',
    'same' => 'Kolom :attribute dan :other harus sama.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'unique' => ':attribute ini sudah terdaftar.',
    'url' => 'Format :attribute harus berupa URL yang valid.',

    'custom' => [
        'email' => [
            'unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau masuk ke akun Anda.',
        ],
    ],

    'attributes' => [
        'email' => 'email',
        'name' => 'nama',
        'password' => 'kata sandi',
        'phone' => 'nomor WhatsApp',
    ],
];
