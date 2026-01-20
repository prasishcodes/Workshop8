<?php $__env->startSection('content'); ?>
    <h1>Edit Student</h1>
    
    <form method="POST" action="?page=update&id=<?php echo e($student['id']); ?>">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo e($student['name']); ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo e($student['email']); ?>" required>

        <label>Course:</label>
        <input type="text" name="course" value="<?php echo e($student['course']); ?>" required>

        <button type="submit">Update Student</button>
        <a href="?page=index">Cancel</a>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/MAMP/htdocs/workshop8/app/views/students/edit.blade.php ENDPATH**/ ?>