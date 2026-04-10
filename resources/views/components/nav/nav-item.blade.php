<li class="nav-item @if($current == $item)) active @endif">
  <a class="nav-link" href="{{ $href }}" >
    <span class="nav-link-icon d-md-none d-lg-inline-block"><i data-feather="{{$icon}}"></i></span>
    <span class="nav-link-title">{{ $title }}</span>
  </a>
</li>
