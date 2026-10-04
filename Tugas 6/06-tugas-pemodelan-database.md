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

## 2. Identifikasi Primary Key dan Foreign Key

### Mahasiswa

| Atribut | Key | Keterangan |
| --- | --- | --- |
| nim | PK | Nomor induk mahasiswa |
| nama | - | Nama mahasiswa |
| program_studi | - | Program studi mahasiswa |
| email | - | Email mahasiswa |
| no_hp | - | Nomor HP mahasiswa |

### Penerbit

| Atribut | Key | Keterangan |
| --- | --- | --- |
| id_penerbit | PK | ID penerbit |
| nama_penerbit | - | Nama penerbit |
| alamat | - | Alamat penerbit |
| no_telepon | - | Nomor telepon penerbit |

### Buku

| Atribut | Key | Keterangan |
| --- | --- | --- |
| id_buku | PK | ID buku |
| isbn | - | ISBN buku |
| judul | - | Judul buku |
| tahun_terbit | - | Tahun terbit |
| stok | - | Jumlah stok |
| id_penerbit | FK | Mengacu ke tabel Penerbit |

### Peminjaman

| Atribut | Key | Keterangan |
| --- | --- | --- |
| id_peminjaman | PK | ID transaksi |
| nim | FK | Mengacu ke tabel Mahasiswa |
| tanggal_pinjam | - | Tanggal peminjaman |
| tanggal_jatuh_tempo | - | Batas pengembalian |
| status | - | Status peminjaman |

### Detail Peminjaman

| Atribut | Key | Keterangan |
| --- | --- | --- |
| id_detail | PK | ID detail |
| id_peminjaman | FK | Mengacu ke tabel Peminjaman |
| id_buku | FK | Mengacu ke tabel Buku |
| tanggal_kembali | - | Tanggal pengembalian |
| kondisi_pengembalian | - | Kondisi buku saat kembali |
| denda | - | Denda jika ada |

## 3. Normalisasi Database

Normalisasi dilakukan untuk mengurangi data yang berulang dan memisahkan data sesuai dengan ketergantungannya.

### UNF

Pada bentuk awal, data buku yang dipinjam masih dapat disimpan lebih dari satu dalam satu kolom.

| ID Peminjaman | NIM | Nama Mahasiswa | Prodi | Tanggal Pinjam | Buku yang Dipinjam |
| --- | --- | --- | --- | --- | --- |
| P001 | D121241077 | Muh. Yusuf Ma'ruf | Teknik Informatika | 2026-09-30 | B001 - Basis Data, B002 - Pemrograman Web |
| P002 | D121241020 | Andi Saputra | Teknik Informatika | 2026-09-30 | B003 - Sistem Operasi |

Pada tabel tersebut kolom `Buku yang Dipinjam` masih memiliki lebih dari satu nilai. Karena itu bentuk ini belum memenuhi 1NF.

### 1NF

Pada 1NF setiap kolom harus berisi satu nilai. Buku yang sebelumnya berada dalam satu kolom dipisahkan menjadi baris yang berbeda.

| ID Peminjaman | ID Buku | NIM | Nama Mahasiswa | Prodi | Tanggal Pinjam | ISBN | Judul | ID Penerbit | Nama Penerbit |
| --- | --- | --- | --- | --- | --- | --- | --- | --- | --- |
| P001 | B001 | D121241077 | Muh. Yusuf Ma'ruf | Teknik Informatika | 2026-09-30 | 978001 | Basis Data | PN01 | Informatika Press |
| P001 | B002 | D121241077 | Muh. Yusuf Ma'ruf | Teknik Informatika | 2026-09-30 | 978002 | Pemrograman Web | PN02 | Teknologi Media |
| P002 | B003 | D121241020 | Andi Saputra | Teknik Informatika | 2026-09-30 | 978003 | Sistem Operasi | PN01 | Informatika Press |

Pada bentuk ini kombinasi `id_peminjaman` dan `id_buku` dapat digunakan sebagai kunci.

Masih terdapat ketergantungan sebagian, misalnya:

```text
id_peminjaman -> nim, tanggal_pinjam
id_buku -> isbn, judul, id_penerbit 
```

### 2NF

Pada 2NF, atribut yang hanya bergantung pada sebagian dari kunci dipisahkan ke tabel masing-masing.

#### Peminjaman

| ID Peminjaman | NIM | Nama Mahasiswa | Prodi | Tanggal Pinjam | Tanggal Jatuh Tempo |
| --- | --- | --- | --- | --- | --- |
| P001 | D121241077 | Muh. Yusuf Ma'ruf | Teknik Informatika | 2026-09-30 | 2026-10-07 |
| P002 | D121241020 | Andi Saputra | Teknik Informatika | 2026-09-30 | 2026-10-07 |

#### Buku

| ID Buku | ISBN | Judul | ID Penerbit | Nama Penerbit |
| --- | --- | --- | --- | --- |
| B001 | 978001 | Basis Data | PN01 | Informatika Press |
| B002 | 978002 | Pemrograman Web | PN02 | Teknologi Media |
| B003 | 978003 | Sistem Operasi | PN01 | Informatika Press |

#### Detail Peminjaman

| ID Peminjaman | ID Buku | Tanggal Kembali | Denda |
| --- | --- | --- | ---: |
| P001 | B001 | 2026-10-05 | 0 |
| P001 | B002 | 2026-10-05 | 0 |
| P002 | B003 | NULL | 0 |

Pada tahap ini ketergantungan sebagian sudah dipisahkan.

Masih terdapat ketergantungan transitif, contohnya:

```text
id_peminjaman -> nim -> nama, program_studi

id_buku -> id_penerbit -> nama_penerbit
```

### 3NF

Pada 3NF, data yang masih memiliki ketergantungan transitif dipisahkan menjadi tabel tersendiri.

Hasil akhirnya adalah:

```text
MAHASISWA
nim (PK)
nama
program_studi
email
no_hp

PENERBIT
id_penerbit (PK)
nama_penerbit
alamat
no_telepon

BUKU
id_buku (PK)
isbn
judul
tahun_terbit
stok
id_penerbit (FK)

PEMINJAMAN
id_peminjaman (PK)
nim (FK)
tanggal_pinjam
tanggal_jatuh_tempo
status

DETAIL_PEMINJAMAN
id_detail (PK)
id_peminjaman (FK)
id_buku (FK)
tanggal_kembali
kondisi_pengembalian
denda
```

## 4. Rancangan Tabel Akhir

### Tabel `mahasiswa`

| Kolom | Tipe Data | Constraint | Keterangan |
| --- | --- | --- | --- |
| nim | VARCHAR(15) | PRIMARY KEY | Nomor induk mahasiswa |
| nama | VARCHAR(100) | NOT NULL | Nama mahasiswa |
| program_studi | VARCHAR(100) | NOT NULL | Program studi |
| email | VARCHAR(100) | UNIQUE, NOT NULL | Email mahasiswa |
| no_hp | VARCHAR(20) | NULL | Nomor HP |

### Tabel `penerbit`

| Kolom | Tipe Data | Constraint | Keterangan |
| --- | --- | --- | --- |
| id_penerbit | INT | PRIMARY KEY, AUTO_INCREMENT | ID penerbit |
| nama_penerbit | VARCHAR(100) | NOT NULL | Nama penerbit |
| alamat | VARCHAR(255) | NULL | Alamat penerbit |
| no_telepon | VARCHAR(20) | NULL | Nomor telepon |

### Tabel `buku`

| Kolom | Tipe Data | Constraint | Keterangan |
| --- | --- | --- | --- |
| id_buku | INT | PRIMARY KEY, AUTO_INCREMENT | ID buku |
| isbn | VARCHAR(20) | UNIQUE, NOT NULL | ISBN buku |
| judul | VARCHAR(200) | NOT NULL | Judul buku |
| tahun_terbit | YEAR | NOT NULL | Tahun terbit |
| stok | INT | NOT NULL | Jumlah stok |
| id_penerbit | INT | FOREIGN KEY, NOT NULL | Referensi penerbit |

Foreign Key:

```text
buku.id_penerbit -> penerbit.id_penerbit
```

## 5. Visualisasi ERD

```mermaid
erDiagram
    MAHASISWA ||--o{ PEMINJAMAN : melakukan
    PENERBIT ||--o{ BUKU : menerbitkan
    PEMINJAMAN ||--|{ DETAIL_PEMINJAMAN : memiliki
    BUKU ||--o{ DETAIL_PEMINJAMAN : dipinjam

    MAHASISWA {
        varchar nim PK
        varchar nama
        varchar program_studi
        varchar email
        varchar no_hp
    }

    PENERBIT {
        int id_penerbit PK
        varchar nama_penerbit
        varchar alamat
        varchar no_telepon
    }

    BUKU {
        int id_buku PK
        varchar isbn
        varchar judul
        year tahun_terbit
        int stok
        int id_penerbit FK
    }

    PEMINJAMAN {
        int id_peminjaman PK
        varchar nim FK
        date tanggal_pinjam
        date tanggal_jatuh_tempo
        varchar status
    }

    DETAIL_PEMINJAMAN {
        int id_detail PK
        int id_peminjaman FK
        int id_buku FK
        date tanggal_kembali
        varchar kondisi_pengembalian
        decimal denda
    }
```

## 6. Relasi Tabel

```text
MAHASISWA
    |
    | 1
    |
    +------------< N
               PEMINJAMAN
                    |
                    | 1
                    |
                    +------------< N
                         DETAIL_PEMINJAMAN
                              |
                              | N
                              |
                              >------------ 1
                                         BUKU
                                          |
                                          | N
                                          |
                                          >------------ 1
                                                   PENERBIT
```
