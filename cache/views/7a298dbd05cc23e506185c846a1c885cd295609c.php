<?php $__env->startSection('content'); ?>
    <h1>Add New Student</h1>
    
    <form method="POST" action="?page=store">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Course:</label>
        <input type="text" name="course" required>

        <button type="submit">Save Student</button>
        <a href="?page=index">Cancel</a>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/MAMP/htdocs/workshop8/app/views/students/create.blade.php ENDPATH**/ ?>