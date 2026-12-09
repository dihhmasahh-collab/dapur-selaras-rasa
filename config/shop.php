<?php

return [
    'currency' => 'IDR',

    'order_statuses' => [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'pembayaran_diverifikasi' => 'Pembayaran Diverifikasi',
        'dikonfirmasi' => 'Dikonfirmasi',
        'diproses' => 'Diproses',
        'siap_dikirim_diambil' => 'Siap Dikirim/Diambil',
        'dikirim_diambil' => 'Dikirim/Diambil',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ],

    'order_status_order' => [
        'menunggu_pembayaran',
        'pembayaran_diverifikasi',
        'dikonfirmasi',
        'diproses',
        'siap_dikirim_diambil',
        'dikirim_diambil',
        'selesai',
    ],

    'cancellable_by_customer' => [
        'menunggu_pembayaran',
        'pembayaran_diverifikasi',
        'dikonfirmasi',
    ],

    'cancellable_by_admin' => [
        'menunggu_pembayaran',
        'pembayaran_diverifikasi',
        'dikonfirmasi',
        'diproses',
        'siap_dikirim_diambil',
    ],

    /*
    | Transisi maju yang diizinkan. Pembatalan selalu lewat cancel().
    | Transisi ke pembayaran_diverifikasi hanya boleh dihasilkan oleh
    | PaymentVerificationService (atau admin untuk COD).
    */
    'order_transitions' => [
        'menunggu_pembayaran' => ['pembayaran_diverifikasi', 'dikonfirmasi'],
        'pembayaran_diverifikasi' => ['dikonfirmasi'],
        'dikonfirmasi' => ['diproses'],
        'diproses' => ['siap_dikirim_diambil'],
        'siap_dikirim_diambil' => ['dikirim_diambil'],
        'dikirim_diambil' => ['selesai'],
        'selesai' => [],
        'dibatalkan' => [],
    ],

    'payment_methods' => [
        'bank_transfer' => 'Transfer Bank',
        'e_wallet' => 'E-Wallet',
        'cod' => 'COD (Bayar di Tempat)',
    ],

    'payment_schemes' => [
        'full' => 'Bayar Penuh',
        'dp' => 'DP + Pelunasan',
    ],

    'custom_order_statuses' => [
        'menunggu_penawaran' => 'Menunggu Penawaran',
        'penawaran_dikirim' => 'Penawaran Dikirim',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
    ],

    'payment_due_hours' => 24,
    'capacity_warning_percent' => 80,

    'uploads' => [
        'image_mimes' => 'jpg,jpeg,png,webp',
        'image_max_kb' => 4096,
        'document_mimes' => 'jpg,jpeg,png,webp,pdf',
        'document_max_kb' => 5120,
        'max_custom_reference_files' => 3,
    ],

    'brand' => [
        'tagline' => 'Catering rumahan, rasa yang diingat.',
        'short_description' => 'Hantaran, tumpeng, kue, snack box, nasi box, dan parsel untuk momen yang berarti.',
        'default_city' => 'Indonesia',
    ],
];
