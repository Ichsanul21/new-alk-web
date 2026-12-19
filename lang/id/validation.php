<?php

return [
    'required' => ':attribute wajib diisi.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'string' => ':attribute harus berupa teks.',
    'min' => [
        'string' => ':attribute minimal :min karakter.',
    ],
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
    ],
    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'phone' => 'nomor WhatsApp',
        'message' => 'pesan',
    ],
];
