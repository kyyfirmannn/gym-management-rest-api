# Gym-Management REST API

REST API untuk mengelola sistem manajemen gym menggunakan Laravel. API ini menyediakan fitur pengelolaan data pelatih, anggota gym, paket keanggotaan, keanggotaan, dan pembayaran.

## Teknologi

- PHP
- Laravel
- MySQL
- Eloquent ORM
- Postman

## Fitur

- CRUD Trainers
- CRUD Members
- CRUD Membership Plans
- CRUD Memberships
- CRUD Payments
- Relasi One-to-Many dan Many-to-One antar tabel
- Validasi input
- RESTful API menggunakan API Resource
- Eager Loading
- Pagination

## Database

Project ini menggunakan lima tabel utama:

| **Tabel**          | **Keterangan**                                            |
| ------------------ | --------------------------------------------------------- |
| `trainers`         | Menyimpan data pelatih gym                                |
| `members`          | Menyimpan data anggota gym dan trainer yang membimbing    |
| `membership_plans` | Menyimpan informasi paket keanggotaan gym                 |
| `memberships`      | Menyimpan data keanggotaan anggota dan paket yang dipilih |
| `payments`         | Menyimpan data pembayaran keanggotaan                     |

Relasi database menggunakan Eloquent ORM dengan hubungan One-to-Many dan Many-to-One:

- Satu trainer dapat memiliki banyak member.
- Satu member dapat memiliki banyak membership.
- Satu membership plan dapat digunakan oleh banyak membership.
- Satu membership dapat memiliki banyak payment.

## API Endpoints

Base URL: `http://127.0.0.1:8000/api`

### Trainers

| **Method** | **Endpoint**     | **Fungsi**                 |
| ---------- | ---------------- | -------------------------- |
| GET        | `/trainers`      | Menampilkan daftar trainer |
| POST       | `/trainers`      | Menambahkan trainer        |
| GET        | `/trainers/{id}` | Detail trainer             |
| PUT/PATCH  | `/trainers/{id}` | Mengubah data trainer      |
| DELETE     | `/trainers/{id}` | Menghapus trainer          |

### Members

| **Method** | **Endpoint**    | **Fungsi**                |
| ---------- | --------------- | ------------------------- |
| GET        | `/members`      | Menampilkan daftar member |
| POST       | `/members`      | Menambahkan member        |
| GET        | `/members/{id}` | Detail member             |
| PUT/PATCH  | `/members/{id}` | Mengubah data member      |
| DELETE     | `/members/{id}` | Menghapus member          |

### Membership Plans

| **Method** | **Endpoint**             | **Fungsi**               |
| ---------- | ------------------------ | ------------------------ |
| GET        | `/membership-plans`      | Menampilkan daftar paket |
| POST       | `/membership-plans`      | Menambahkan paket        |
| GET        | `/membership-plans/{id}` | Detail paket             |
| PUT/PATCH  | `/membership-plans/{id}` | Mengubah paket           |
| DELETE     | `/membership-plans/{id}` | Menghapus paket          |

### Memberships

| **Method** | **Endpoint**        | **Fungsi**                    |
| ---------- | ------------------- | ----------------------------- |
| GET        | `/memberships`      | Menampilkan daftar membership |
| POST       | `/memberships`      | Menambahkan membership        |
| GET        | `/memberships/{id}` | Detail membership             |
| PUT/PATCH  | `/memberships/{id}` | Mengubah membership           |
| DELETE     | `/memberships/{id}` | Menghapus membership          |

### Payments

| **Method** | **Endpoint**     | **Fungsi**                    |
| ---------- | ---------------- | ----------------------------- |
| GET        | `/payments`      | Menampilkan daftar pembayaran |
| POST       | `/payments`      | Menambahkan pembayaran        |
| GET        | `/payments/{id}` | Detail pembayaran             |
| PUT/PATCH  | `/payments/{id}` | Mengubah pembayaran           |
| DELETE     | `/payments/{id}` | Menghapus pembayaran          |

## Pengujian API

Pengujian API dilakukan menggunakan Postman dengan beberapa skenario:

- GET, POST, PUT, dan DELETE pada setiap resource.
- Pengujian validasi input.
- Pengujian relasi antar tabel.
- Pengujian pagination.
- Pengujian pengambilan data menggunakan Eager Loading.

## Repository

GitHub: https://github.com/kyyfirmannn/gym-management-rest-api
