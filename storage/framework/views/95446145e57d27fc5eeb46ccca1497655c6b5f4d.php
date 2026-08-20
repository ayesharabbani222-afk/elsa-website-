<style>
.marquee {
  overflow: hidden;
  white-space: nowrap;
  width: 100%;
}

.marquee-content {
  display: inline-block;
  white-space: nowrap;
  animation: marquee 30s linear infinite; /* Increased from typical 20s */
}

.marquee-item {
  display: inline-block;
  padding: 0 2rem; /* Adjust spacing between items */
}

@keyframes marquee {
  0% {
    transform: translateX(0);
  }
  100% {
    transform: translateX(-100%);
  }
}
</style>
<div id="marquee" class="marquee">

  <div class="marquee-content">
      <?php $__currentLoopData = $marquees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <span class="marquee-item"><?php echo $item->content; ?></span>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>
<?php /**PATH C:\Users\line\Downloads\ROI-main\resources\views/frontend/layout/marque.blade.php ENDPATH**/ ?>