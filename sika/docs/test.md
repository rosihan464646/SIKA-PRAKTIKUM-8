| ID | Skenario | Expected | Actual | Status |
|---|---|---|---|---|
| AU-01 | Buka dashboard tanpa login | redirect ke login |  |  |
| AU-02 | Password salah | pesan generik, tanpa session |  |  |
| AU-03 | Login benar | dashboard, session ID berubah |  |  |
| AU-04 | Gagal 5 kali | terkunci 60 detik |  |  |
| AU-05 | Logout | kembali ke login |  |  |
| AZ-01 | Dosen buka r=mhs-form | 403 |  |  |
| AZ-02 | Mahasiswa buka r=krs | 403 |  |  |
| AZ-03 | Mahasiswa buka r=my-krs&nim=24010002 | tetap KRS sendiri |  |  |
| CS-01 | POST hapus tanpa token | 403 |  |  |
| FN-01 | Tambah mahasiswa valid | tersimpan dan tampil |  |  |
| FN-02 | Email invalid / NIM duplikat | ditolak dengan pesan |  |  |
| FN-03 | CRUD dosen dan mata kuliah | berhasil |  |  |
| FN-04 | KRS valid lalu duplikat | tersimpan, lalu ditolak |  |  |
| SE-01 | Nama berisi tag script | tampil sebagai teks |  |  |
| SE-02 | Buka r=acak | 404 |  |  |
| UI-01 | Lebar 360 px | fitur tetap dapat dipakai |  |  |
| RC-01 | Instal di database kosong sesuai README | berhasil |  |  |
