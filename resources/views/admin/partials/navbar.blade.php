<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <ul class="navbar-nav ml-auto">

        <li class="nav-item">
            <span class="nav-link">
                Xin chào, {{ auth()->user()->name }}
            </span>
        </li>

        <li class="nav-item">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault();
                        document.getElementById('logout-form').submit();"
               class="nav-link">
                <i class="fas fa-sign-out-alt"></i>
            </a>

            <form id="logout-form"
                  action="{{ route('logout') }}"
                  method="POST"
                  style="display:none;">
                @csrf
            </form>
        </li>

    </ul>

</nav>
