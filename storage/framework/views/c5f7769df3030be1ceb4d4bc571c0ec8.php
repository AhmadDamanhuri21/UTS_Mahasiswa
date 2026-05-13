<h1>Tambah Mahasiswa</h1>
<?php if($errors->any()): ?>
<ul>
    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li><?php echo e($error); ?></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php endif; ?>

<form action="/mahasiswa" method="POST">
    <?php echo csrf_field(); ?>

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama_lengkap"><br><br>

    <label>NIM</label><br>
    <input type="text" name="nim"><br><br>

    <label>Program Studi</label><br>
    <input type="text" name="program_studi"><br><br>

    <label>Angkatan</label><br>
    <input type="number" name="angkatan"><br><br>

    <button type="submit">Simpan</button>
</form><?php /**PATH C:\xampp\htdocs\uts-mahasiswa\resources\views/mahasiswa/create.blade.php ENDPATH**/ ?>