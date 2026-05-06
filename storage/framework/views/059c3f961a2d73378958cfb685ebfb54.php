<!DOCTYPE html>
<html>

<head>
    <title>Data Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>

<body>

<div class="container mt-4">

    <div class="title mb-3">
        <h1>Data Masyarakat</h1>
    </div>

    <div class="top-action mb-3">
        <a href="<?php echo e(route('masyarakats.create')); ?>" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nomor KTP</th>
                <th>Nomor KK</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php $__currentLoopData = $masyarakats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($index + 1); ?></td>
                <td><?php echo e($item->nama); ?></td>
                <td><?php echo e($item->nomor_ktp); ?></td>
                <td><?php echo e($item->nomor_kk); ?></td>
                <td><?php echo e($item->jenis_kelamin); ?></td>
                <td><?php echo e($item->alamat); ?></td>

                <td>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            Aksi
                        </button>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item"
                                   href="<?php echo e(route('masyarakats.edit', $item->id)); ?>">
                                    Edit
                                </a>
                            </li>

                            <li>
                                <form action="<?php echo e(route('masyarakats.destroy', $item->id)); ?>"
                                      method="POST"
                                      onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit" class="dropdown-item text-danger">
                                        Hapus
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

</div>

<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html><?php /**PATH C:\laragon\www\laravel12\resources\views/masyarakats/index.blade.php ENDPATH**/ ?>