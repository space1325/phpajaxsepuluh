1) Jelaskan apa itu AJAX dan bagaimana cara kerjanya dalam konteks pengembangan web!
   => AJAX (Asynchronous JavaScript and XML) adalah teknik pengembangan web yang memungkinkan halaman mengirim dan menerima data dari server di latar belakang,
      tanpa memuat ulang seluruh halaman. Meskipun namanya memuat "XML", data yang dipertukarkan saat ini lebih sering berupa JSON, teks biasa, atau HTML.

   Cara kerja AJAX:
   - Pengguna melakukan aksi di halaman, misalnya menekan tombol atau mengetik.
   - JavaScript membuat objek permintaan (XMLHttpRequest atau fetch) dan mengirimkannya ke server secara asinkron.
   - Server (misalnya PHP) memproses permintaan, lalu mengirim respons.
   - JavaScript menerima respons, lalu memperbarui bagian tertentu dari halaman lewat manipulasi DOM, tanpa reload.
     
2) Sebutkan contoh kasus nyata dimana AJAX digunakan untuk meningkatkan pengalaman 
pengguna (User Experience).
   => - Autocomplete/saran pencarian di Google atau marketplace: saran muncul saat mengetik tanpa menekan enter.
      - Tombol "Like"/komentar di media sosial: jumlah like bertambah langsung tanpa halaman refresh.
      - Validasi form real-time, misalnya cek ketersediaan username atau email saat mendaftar.
      - Infinite scroll di Instagram, Twitter/X, atau Tokopedia: konten baru dimuat saat pengguna scroll.
      - Notifikasi dan chat (Gmail, WhatsApp Web): pesan baru muncul tanpa reload.
