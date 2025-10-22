<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="/">CLS Laskutus</a>
        
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse nav-justified" style="text-align: center;" id="navbarSupportedContent">

            <a class="nav-item nav-link" href="/customers">Customers</a>
            <a class="nav-item nav-link" href="/products">Products</a>
            <a class="nav-item nav-link" href="/offers">Offers</a>
            <a class="nav-item nav-link" href="/bills">Bills</a>
            @guest
                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                
            @else
                <a class="nav-link" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                        document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @endguest        
        </div>
    </div>
</nav>