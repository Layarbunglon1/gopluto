<?php

return [

    /*
     *
     * Shared translations.
     *
     */
    'title' => 'Installer ' . config('installer.item_name'),
    'next' => 'Langkah Berikutnya',
    'back' => 'Kembali',
    'finish' => 'Instal',
    'forms' => [
        'errorTitle' => 'Terjadi kesalahan berikut:',
    ],

    /*
     *
     * Home page translations.
     *
     */
    'welcome' => [
        'templateTitle' => 'Selamat Datang',
        'title'   => 'Installer ' . config('installer.item_name'),
        'message' => 'Panduan instalasi dan pengaturan yang mudah.',
        'next'    => 'Periksa Persyaratan',
    ],

    /*
     *
     * Requirements page translations.
     *
     */
    'requirements' => [
        'templateTitle' => 'Langkah 1 | Persyaratan Server',
        'title' => 'Persyaratan Server',
        'next'    => 'Periksa Izin',
    ],

    /*
     *
     * Permissions page translations.
     *
     */
    'permissions' => [
        'templateTitle' => 'Langkah 2 | Izin',
        'title' => 'Izin',
        'next' => 'Konfigurasi Lingkungan',
    ],

    /*
     *
     * License page translations.
     *
     */
    'license' => [
        'templateTitle' => 'Langkah 3 | Verifikasi Lisensi',
        'title' => 'Verifikasi Lisensi',
        'next' => 'Verifikasi',
    ],

    /*
     *
     * Environment page translations.
     *
     */
    'environment' => [
        'menu' => [
            'templateTitle' => 'Langkah 4 | Pengaturan Lingkungan',
            'title' => 'Pengaturan Lingkungan',
            'desc' => 'Silakan pilih cara Anda ingin mengonfigurasi file <code>.env</code> aplikasi.',
            'wizard-button' => 'Panduan Form',
            'classic-button' => 'Editor Teks Klasik',
        ],
        'wizard' => [
            'templateTitle' => 'Langkah 4 | Pengaturan Lingkungan & Database',
            'title' => 'Pengaturan Lingkungan & Database',
            'tabs' => [
                'environment' => 'Lingkungan',
                'database' => 'Database',
                'application' => 'Aplikasi',
            ],
            'form' => [
                'name_required' => 'Nama lingkungan wajib diisi.',
                'app_name_label' => 'Nama Aplikasi',
                'app_name_placeholder' => 'Nama Aplikasi',
                'app_environment_label' => 'Lingkungan Aplikasi',
                'app_environment_label_local' => 'Lokal',
                'app_environment_label_developement' => 'Pengembangan',
                'app_environment_label_qa' => 'Qa',
                'app_environment_label_production' => 'Produksi',
                'app_environment_label_other' => 'Lainnya',
                'app_environment_placeholder_other' => 'Masukkan lingkungan aplikasi...',
                'app_debug_label' => 'Mode Debug Aplikasi',
                'app_debug_label_true' => 'Aktif',
                'app_debug_label_false' => 'Nonaktif',
                'app_log_level_label' => 'Level Log Aplikasi',
                'app_log_level_label_debug' => 'debug',
                'app_log_level_label_info' => 'info',
                'app_log_level_label_notice' => 'notice',
                'app_log_level_label_warning' => 'warning',
                'app_log_level_label_error' => 'error',
                'app_log_level_label_critical' => 'critical',
                'app_log_level_label_alert' => 'alert',
                'app_log_level_label_emergency' => 'emergency',
                'app_url_label' => 'URL Aplikasi',
                'app_url_placeholder' => 'URL Aplikasi',
                'website_host_label' => 'Host Website',
                'website_host_placeholder' => 'Host Website',
                'db_connection_failed' => 'Tidak dapat terhubung ke database.',
                'db_connection_label' => 'Koneksi Database',
                'db_connection_label_mysql' => 'mysql',
                'db_connection_label_sqlite' => 'sqlite',
                'db_connection_label_pgsql' => 'pgsql',
                'db_connection_label_sqlsrv' => 'sqlsrv',
                'db_host_label' => 'Host Database',
                'db_host_placeholder' => 'Host Database',
                'db_port_label' => 'Port Database',
                'db_port_placeholder' => 'Port Database',
                'db_name_label' => 'Nama Database',
                'db_name_placeholder' => 'Nama Database',
                'db_username_label' => 'Username Database',
                'db_username_placeholder' => 'Username Database',
                'db_password_label' => 'Password Database',
                'db_password_placeholder' => 'Password Database',

                'app_tabs' => [
                    'more_info' => 'Info Tambahan',
                    'broadcasting_title' => 'Broadcasting, Cache, Session, &amp; Queue',
                    'broadcasting_label' => 'Driver Broadcast',
                    'broadcasting_placeholder' => 'Driver Broadcast',
                    'cache_label' => 'Driver Cache',
                    'cache_placeholder' => 'Driver Cache',
                    'session_label' => 'Driver Session',
                    'session_placeholder' => 'Driver Session',
                    'queue_label' => 'Driver Queue',
                    'queue_placeholder' => 'Driver Queue',
                    'redis_label' => 'Driver Redis',
                    'redis_host' => 'Redis Host',
                    'redis_password' => 'Redis Password',
                    'redis_port' => 'Redis Port',

                    'mail_label' => 'Email',
                    'mail_driver_label' => 'Driver Email',
                    'mail_driver_placeholder' => 'Driver Email',
                    'mail_host_label' => 'Host Email',
                    'mail_host_placeholder' => 'Host Email',
                    'mail_port_label' => 'Port Email',
                    'mail_port_placeholder' => 'Port Email',
                    'mail_username_label' => 'Username Email',
                    'mail_username_placeholder' => 'Username Email',
                    'mail_password_label' => 'Password Email',
                    'mail_password_placeholder' => 'Password Email',
                    'mail_encryption_label' => 'Enkripsi Email',
                    'mail_encryption_placeholder' => 'Enkripsi Email',

                    'pusher_label' => 'Pusher',
                    'pusher_app_id_label' => 'Pusher App ID',
                    'pusher_app_id_palceholder' => 'Pusher App ID',
                    'pusher_app_key_label' => 'Pusher App Key',
                    'pusher_app_key_palceholder' => 'Pusher App Key',
                    'pusher_app_secret_label' => 'Pusher App Secret',
                    'pusher_app_secret_palceholder' => 'Pusher App Secret',
                ],
                'buttons' => [
                    'setup_database' => 'Atur Database & Lingkungan',
                    'setup_application' => 'Atur Aplikasi',
                    'install' => 'Instal',
                ],
            ],
        ],
        'classic' => [
            'templateTitle' => 'Langkah 4 | Pengaturan Lingkungan | Editor Klasik',
            'title' => 'Editor Lingkungan Klasik',
            'save' => 'Simpan .env',
            'back' => 'Gunakan Panduan Form',
            'install' => 'Simpan dan Instal',
        ],
        'success' => 'Pengaturan file .env berhasil disimpan.',
        'errors' => 'File .env tidak dapat disimpan. Silakan buat secara manual.',
    ],

    'install' => 'Instal',

    /*
     *
     * Installed Log translations.
     *
     */
    'installed' => [
        'success_log_message' => config('installer.item_name') . ' berhasil DIINSTAL pada ',
    ],

    /*
     *
     * Final page translations.
     *
     */
    'final' => [
        'title' => 'Instalasi Selesai',
        'templateTitle' => 'Instalasi Selesai',
        'finished' => 'Aplikasi berhasil diinstal.',
        'migration' => 'Output Konsol Migrasi &amp; Seeder:',
        'console' => 'Output Konsol Aplikasi:',
        'log' => 'Catatan Log Instalasi:',
        'env' => 'File .env Akhir:',
        'exit' => 'Klik di sini untuk keluar',
    ],

    /*
     *
     * Update specific translations
     *
     */
    'updater' => [
        /*
         *
         * Shared translations.
         *
         */
        'title' => 'Updater Laravel',

        /*
         *
         * Welcome page translations for update feature.
         *
         */
        'welcome' => [
            'title'   => 'Selamat Datang di Updater',
            'message' => 'Selamat datang di panduan pembaruan.',
        ],

        /*
         *
         * Welcome page translations for update feature.
         *
         */
        'overview' => [
            'title'   => 'Ringkasan',
            'message' => 'Ada 1 pembaruan.|Ada :number pembaruan.',
            'install_updates' => 'Instal Pembaruan',
        ],

        /*
         *
         * Final page translations.
         *
         */
        'final' => [
            'title' => 'Selesai',
            'finished' => 'Database aplikasi berhasil diperbarui.',
            'exit' => 'Klik di sini untuk keluar',
        ],

        'log' => [
            'success_message' => 'Laravel Installer berhasil DIPERBARUI pada ',
        ],
    ],
];
