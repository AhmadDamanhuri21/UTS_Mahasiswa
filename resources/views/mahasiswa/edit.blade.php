<h1>Edit Mahasiswa</h1>

<form action="/mahasiswa/{{ $mahasiswa->id }}"
      method="POST">

    @csrf
    @method('PUT')

    <label>Nama Lengkap</label><br>
    <input type="text"
           name="nama_lengkap"
           value="{{ $mahasiswa->nama_lengkap }}">
    <br><br>

    <label>NIM</label><br>
    <input type="text"
           name="nim"
           value="{{ $mahasiswa->nim }}">
    <br><br>

    <label>Program Studi</label><br>
    <input type="text"
           name="program_studi"
           value="{{ $mahasiswa->program_studi }}">
    <br><br>

    <label>Angkatan</label><br>
    <input type="number"
           name="angkatan"
           value="{{ $mahasiswa->angkatan }}">
    <br><br>

    <button type="submit">
        Update
    </button>
</form>