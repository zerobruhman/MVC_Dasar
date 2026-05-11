# CRUD Siswa dengan MVC (Model, View, Controller)

## Konsep yang Dipelajari
- `require_once` & ``include``: Eksekusi script tanpa harus ketik ulang
## Setup ``koneksi.php``
```php
$host = "";
$user = "";
$password = "";
$nama_db = "";

$koneksi = mysqli_connect($host, $user, $password, $nama_db);

if (!$koneksi){
    die("Koneksi Gagal! : " . mysqli_connect_error());
}
```
## Workflow
![alt text](workflow.png)

## Next
- Tambahkan Delete