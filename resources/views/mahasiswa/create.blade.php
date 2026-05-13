<h1>Tambah Mahasiswa</h1>
@if ($errors->any())
<ul>
    @foreach($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
</ul>
@endif

<form action="/mahasiswa" method="POST">
    @csrf

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama_lengkap"><br><br>

    <label>NIM</label><br>
    <input type="text" name="nim"><br><br>

    <label>Program Studi</label><br>
    <input type="text" name="program_studi"><br><br>

    <label>Angkatan</label><br>
    <input type="number" name="angkatan"><br><br>

    <button type="submit">Simpan</button>
</form>