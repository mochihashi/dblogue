<li class="nav-item dropdown @if($current == $item) active @endif">
  <a class="nav-link dropdown-toggle" href="#navbar-{{$item}}" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false" >
    <span class="nav-link-icon d-md-none d-lg-inline-block"><i data-feather="{{$icon}}"></i></span>
    <span class="nav-link-title">{{ $title }}</span>
  </a>
  <div class="dropdown-menu">
    <div class="dropdown-menu-columns">
      <div class="dropdown-menu-column">
      {{ $slot }}
      </div>
    </div>
  </div>
</li>
