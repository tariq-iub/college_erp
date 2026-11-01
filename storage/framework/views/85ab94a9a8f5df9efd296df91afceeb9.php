<?php
// Extract directive's "with" parameter (overrides component properties)
$__islandScope = (function($name = null, $token = null, $lazy = false, $defer = false, $always = false, $skip = false, $with = []) {
    return $with;
})(name: 'inspector-details', skip: true, always: true);
if (!empty($__islandScope)) {
    extract($__islandScope, EXTR_OVERWRITE);
}

// Extract runtime "with" parameter if provided (overrides everything)
if (isset($__runtimeWith) && is_array($__runtimeWith) && !empty($__runtimeWith)) {
    extract($__runtimeWith, EXTR_OVERWRITE);
}
?>

                            <?php if (isset($__placeholder)) { ob_start(); } if (isset($__placeholder)): ?>
                                <span data-ndb-inspector-placeholder hidden></span>
                            <?php endif; if (isset($__placeholder)) { echo ob_get_clean(); return; } ?>

                            <?php ($profile = $this->profile); ?>
                            <?php ($inspectorKey = $selectedInspector); ?>
                            <?php ($inspector = $profile['inspectors'][$inspectorKey] ?? null); ?>
                            <?php echo $__env->make('newdebugbar::livewire.inspector-panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php /**PATH D:\Projects\www\college_erp\storage\framework\views/livewire/islands/59fee033-1.blade.php ENDPATH**/ ?>