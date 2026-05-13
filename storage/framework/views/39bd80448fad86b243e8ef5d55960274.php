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

    <?php $__currentLoopData = $mahasiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mhs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>

        <td><?php echo e($mhs->nama_lengkap); ?></td>
        <td><?php echo e($mhs->nim); ?></td>
        <td><?php echo e($mhs->program_studi); ?></td>
        <td><?php echo e($mhs->angkatan); ?></td>

        <td>
            <a href="/mahasiswa/<?php echo e($mhs->id); ?>"> Detail </a>

            <a href="/mahasiswa/<?php echo e($mhs->id); ?>/edit">
                Edit
            </a>

           <form action="/mahasiswa/<?php echo e($mhs->id); ?>"
      method="POST"
      style="display:inline;">

    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>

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
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</table><?php /**PATH C:\xampp\htdocs\uts-mahasiswa\resources\views/mahasiswa/index.blade.php ENDPATH**/ ?>