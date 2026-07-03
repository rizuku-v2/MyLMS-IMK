<?php

// Root proyek. Document root aplikasi sebenarnya ada di folder public/.
// File ini hanya mengalihkan ke sana agar http://localhost/mylms/ langsung
// menampilkan aplikasi, bukan daftar isi folder.
header('Location: public/');
exit;
