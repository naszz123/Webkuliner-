<?php
declare(strict_types=1);

// Daftar rute: [metode, pola path, nama handler, layout].
// Pola memakai regex bila diawali '#'; selain itu dicocokkan persis.
return [
    ['GET', '/', 'page_home'],
    ['GET', '/pesan', 'page_order'],
    ['GET', '/pesan/kode-promo', 'promo_lookup'],
    ['POST', '/pesan', 'order_submit'],
    ['GET', '/pesan/berhasil', 'page_order_success'],
    ['GET', '/ulasan', 'page_review'],
    ['POST', '/ulasan', 'review_submit'],

    ['GET', '/admin/login', 'admin_login_form'],
    ['POST', '/admin/login', 'admin_login_submit'],
    ['POST', '/admin/logout', 'admin_logout'],

    ['GET', '/admin', 'admin_dashboard'],
    ['GET', '/admin/produk', 'admin_products'],
    ['GET', '/admin/produk/tambah', 'admin_product_create'],
    ['POST', '/admin/produk/tambah', 'admin_product_store'],
    ['GET', '#^/admin/produk/(\d+)/edit$#', 'admin_product_edit'],
    ['POST', '#^/admin/produk/(\d+)/edit$#', 'admin_product_update'],
    ['POST', '#^/admin/produk/(\d+)/hapus$#', 'admin_product_delete'],
    ['GET', '/admin/pesanan', 'admin_orders'],
    ['GET', '#^/admin/pesanan/(\d+)$#', 'admin_order_detail'],
    ['POST', '#^/admin/pesanan/(\d+)/status$#', 'admin_order_status'],
    ['GET', '/admin/ulasan', 'admin_reviews'],
    ['GET', '/admin/transaksi', 'admin_transactions'],
    ['GET', '/admin/transaksi/tambah', 'admin_transaction_create'],
    ['POST', '/admin/transaksi/tambah', 'admin_transaction_store'],
    ['GET', '/admin/kode-promo', 'admin_promos'],
    ['POST', '/admin/kode-promo/tambah', 'admin_promo_store'],
    ['POST', '#^/admin/kode-promo/(\d+)/status$#', 'admin_promo_status'],
    ['GET', '/admin/pengaturan', 'admin_settings'],
    ['POST', '/admin/pengaturan', 'admin_settings_update'],

    ['GET', '#^/media/produk/([a-f0-9]{32}\.jpg)$#', 'media_produk'],
    ['GET', '#^/media/pengaturan/([a-f0-9]{32}\.(?:jpg|png))$#', 'media_pengaturan'],
    ['GET', '#^/admin/media/ulasan/([a-f0-9]{32}\.(?:jpg|mp4))$#', 'media_ulasan'],
];
