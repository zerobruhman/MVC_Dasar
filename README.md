# CRUD Siswa dengan MVC (Model, View, Controller)

## Konsep yang Dipelajari
- `require_once` & ``include``: Eksekusi script tanpa harus ketik ulang
- Prepared Statement Object Oriented `->` lebih ringkas daripada Prosedural `mysqli_...`

### Sebelum (Prosedural)
```php
$pernyataan = mysqli_prepare($koneksi, "INSERT INTO Siswa (nama, umur) VALUES(?, ?)");
mysqli_stmt_bind_param($pernyataan, "si", $nama, $umur);
mysqli_stmt_execute($pernyataan);
```
### Sesudah (Object Oriented)
```php
$pernyataan = $koneksi->prepare("INSERT INTO Siswa (nama, umur) VALUES(?, ?)");
$pernyataan->bind_param("si", $nama, $umur);
$pernyataan->execute();
```
---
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
---
## Struktur Folder
```text
proyek-siswa/
├── config/             
├── controllers/        
├── models/             
├── views/              
└── index.php           
```
## Workflow
![alt text](workflow.png)
---
## Tampilan Website
![alt text](website.png)
