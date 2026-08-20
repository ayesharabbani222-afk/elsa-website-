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
      @foreach($marquees as $item)
          <span class="marquee-item">{!! $item->content !!}</span>
      @endforeach
  </div>
</div>
