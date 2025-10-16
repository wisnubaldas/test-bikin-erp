Buat aplikasi dengan kondisi berikut berikut :  
\========================================================================  
Bahasa Pemrograman 	: PHP  
Database 		  	: MYSQL (user: root, pass:"", db:belekok, server:localhost) 
Framework 		  	: Codeigniter 4  
Front End			: Vanilla JS  

\========================================================================

1. Authentication & Master Data  
   1. Login User dengan minimal 2 role (Admin/Manager & Staff)  
      * \- Admin/Manager → bisa akses ke semua menu (master, transaksi, approval)  
      * \- Staff → akses terbatas (hanya bisa input transaksi, tidak bisa approval kalau nilai pembelian lebih dari 10.000.000)  
   2. CRUD Master data Item  
      * \- Untuk mengelola data barang  
   3. CRUD Supplier  
      * \- Untuk mengelola data Supplier  
   4. CRUD Customers  
      * \- Untuk mengelola data Customer  
2. Transaksi Dasar  
   1. Purchase Order (PO)  
      * User (Staff) bisa membuat PO ke supplier  
      * Jika disetujui (Approved) → bisa lanjut ke Goods Receipt (GRN).  
      * Jika ditolak (Rejected) → PO tidak bisa diproses lebih lanjut  
   2. Good Receipt  
      * Setelah PO disetujui, user bisa membuat GRN.  
      * Jika disetujui (Approved) → GRN akan menambah stok barang di gudang.  
      * Jika ditolak (Rejected) → GRN tidak melakukan apapun, dan PO masih bisa diambil ulang  
   3. Sales Order (SO)  
      * User bisa membuat SO dari customer.  
      * Setelah diproses → lanjut ke Delivery  
      * Jika ditolak (Rejected) → SO tidak bisa diproses lebih lanjut.  
   4. Delivery  
      * Setelah SO disetujui, user bisa membuat DELIVERY.  
      * Jika disetujui (Approved) → DELIVERY akan mengurangi stok barang  di gudang.  
      * Jika ditolak (Rejected) → Delivery tidak melakukan apapun, dan SO masih bisa diambil ulang  
      * Validasi Stok tidak boleh lebih kecil dari qty pesanan

3. Business Rules  
   1. Approval  
      * PO \>= 10.000.000 harus disetujui Admin/Manager  
      * PO \< 10.000.000 cukup disetujui oleh Staff biasa  
      * PO Jika tidak disetujui → tidak bisa membuat GRN (stok tidak boleh masuk)  
   2. Multi Warehouse  
      * Setiap item punya stok gudang yang berbeda  
4. Reporting **(optional)**  
   1. Laporan Stok  
      * Laporan Stok saat ini  
   2. Laporan Stock Card   
      * Laporan detail keluar masuk barang  
   3. Laporan Top 5 Produk Terjual  
      * Laporan Produk Terjual dalam 1 bulan terakhir  
   4. Laporan Aging Stock  
      * Laporan Produk yang tidak keluar dalam 90 hari terakhir  
5. Export Data / Notifikasi  **(optional)**  
   1. API sederhana untuk saldo stok per item  
   2. Export Laporan ke Excel / PDF  
   3. Notifikasi di Dashboard apabila stok \< minimum  
      * Tampilkan notifikasi stok minimum di dashboard  
      * Minimum Stok dapat di set per Item

