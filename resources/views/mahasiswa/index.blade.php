<h1>Data Mahasiswa</h1>

<a href="/mahasiswa/create">Tambah Mahasiswa</a>

<table border="1" cellpadding="10">

    <tr>
        <th>Nama</th>
        <th>NIM</th>
        <th>Program Studi</th>
        <th>Angkatan</th>
        <th>Aksi</th>
    </tr>

    @foreach($mahasiswa as $mhs)
    <tr>

        <td>{{ $mhs->nama_lengkap }}</td>
        <td>{{ $mhs->nim }}</td>
        <td>{{ $mhs->program_studi }}</td>
        <td>{{ $mhs->angkatan }}</td>

        <td>
            <a href="/mahasiswa/{{ $mhs->id }}"> Detail </a>

            <a href="/mahasiswa/{{ $mhs->id }}/edit">
                Edit
            </a>

           <form action="/mahasiswa/{{ $mhs->id }}"
      method="POST"
      style="display:inline;">

    @csrf
    @method('DELETE')

    <button type="submit"
    style="
        background:none;
        border:none;
        color:blue;
        text-decoration:underline;
        cursor:pointer;
        padding:0;
        font:inherit;
    ">
        Hapus
    </button>

</form>

        </td>

    </tr>
    @endforeach

</table>