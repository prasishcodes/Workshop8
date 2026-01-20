<?php $__env->startSection('content'); ?>
    <h1>Student List</h1>
    <a href="?page=create" class="btn btn-add">Add New Student</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($student['id']); ?></td>
                    <td><?php echo e($student['name']); ?></td>
                    <td><?php echo e($student['email']); ?></td>
                    <td><?php echo e($student['course']); ?></td>
                    <td>
                        <a href="?page=edit&id=<?php echo e($student['id']); ?>" class="btn btn-edit">Edit</a>
                        <a href="?page=delete&id=<?php echo e($student['id']); ?>" 
                           class="btn btn-delete"
                           onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5">No students found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/MAMP/htdocs/workshop8/app/views/students/index.blade.php ENDPATH**/ ?>