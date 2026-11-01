<?php $__env->startSection('title', __('Too Many Requests')); ?>
<?php $__env->startSection('code', '429'); ?>
<?php $__env->startSection('message', __('Too many requests')); ?>
<?php $__env->startSection('description', __('Too many requests were received in a short period. Please wait a moment before trying again.')); ?>

<?php echo $__env->make('errors::minimal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\www\college_erp\resources\views\errors\429.blade.php ENDPATH**/ ?>