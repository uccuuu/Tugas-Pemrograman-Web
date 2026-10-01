# Perancangan ERD E-Library Kampus

**Nama : Muh. Yusuf Ma'ruf**
**NIM : D121241077**

## Pendahuluan

E-Library Kampus merupakan rancangan basis data untuk sistem peminjaman buku di perpustakaan kampus. Data yang digunakan meliputi mahasiswa, buku, penerbit, peminjaman, dan pengembalian buku.

## 1. Desain ERD Logis

Pada sistem E-Library terdapat beberapa entitas yang saling berhubungan, yaitu Mahasiswa, Buku, Penerbit, Peminjaman, dan Detail Peminjaman.

### Mahasiswa

Mahasiswa merupakan pengguna yang dapat melakukan peminjaman buku di perpustakaan.

Atribut yang dimiliki:

- `nim`
- `nama`
- `program_studi`
- `email`
- `no_hp`

### Penerbit

Penerbit menyimpan informasi tentang penerbit dari buku yang tersedia di perpustakaan.

Atribut yang dimiliki:

- `id_penerbit`
- `nama_penerbit`
- `alamat`
- `no_telepon`

### Buku

Buku menyimpan informasi buku yang dapat dipinjam mahasiswa.

Atribut yang dimiliki:

- `id_buku`
- `isbn`
- `judul`
- `tahun_terbit`
- `stok`
- `id_penerbit`

### Peminjaman

Peminjaman digunakan untuk mencatat transaksi peminjaman yang dilakukan mahasiswa.

Atribut yang dimiliki:

- `id_peminjaman`
- `nim`
- `tanggal_pinjam`
- `tanggal_jatuh_tempo`
- `status`

### Detail Peminjaman

Detail Peminjaman digunakan untuk mencatat buku yang masuk ke dalam suatu transaksi peminjaman.

Atribut yang dimiliki:

- `id_detail`
- `id_peminjaman`
- `id_buku`
- `tanggal_kembali`
- `kondisi_pengembalian`
- `denda`

### Relasi Antarentitas

Hubungan antarentitas pada sistem ini adalah:

- Satu mahasiswa dapat melakukan beberapa transaksi peminjaman.
- Satu transaksi peminjaman hanya dimiliki oleh satu mahasiswa.
- Satu penerbit dapat menerbitkan beberapa buku.
- Satu buku memiliki satu penerbit.
- Satu transaksi peminjaman dapat berisi beberapa buku.
- Satu buku dapat dipinjam pada transaksi yang berbeda.