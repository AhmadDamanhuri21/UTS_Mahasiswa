<h1>Edit Mahasiswa</h1>

<form action="/mahasiswa/<?php echo e($mahasiswa->id); ?>"
      method="POST">

    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <label>Nama Lengkap</label><br>
    <input type="text"
           name="nama_lengkap"
           value="<?php echo e($mahasiswa->nama_lengkap); ?>">
    <br><br>

    <label>NIM</label><br>
    <input type="text"
           name="nim"
           value="<?php echo e($mahasiswa->nim); ?>">
    <br><br>

    <label>Program Studi</label><br>
    <input type="text"
           name="program_studi"
           value="<?php echo e($mahasiswa->program_studi); ?>">
    <br><br>

    <label>Angkatan</label><br>
    <input type="number"
           name="angkatan"
           value="<?php echo e($mahasiswa->angkatan); ?>">
    <br><br>

    <button type="submit">
        Update
    </button>
</form><?php /**PATH C:\xampp\htdocs\uts-mahasiswa\resources\views/mahasiswa/edit.blade.php ENDPATH**/ ?>