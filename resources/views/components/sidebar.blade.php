<aside class="sidebar">

    <h2>GiziBalita</h2>

    <ul class="sidebar-menu">

        <li class="{{ request()->is('dashboard') ? 'active' : '' }}">
            <a href="/dashboard">
                Dashboard
            </a>
        </li>

        <li class="{{ request()->is('data-uji*') ? 'active' : '' }}">
            <a href="/data-uji">
                Data Uji
            </a>
        </li>

        <li class="{{ request()->is('klasifikasi*') ? 'active' : '' }}">
            <a href="/klasifikasi">
                Hasil Klasifikasi
            </a>
        </li>

        <li class="{{ request()->is('about') ? 'active' : '' }}">
            <a href="/about">About</a>
        </li>

    </ul>

    <form action="/logout" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="logout-btn">
            Logout
        </button>
    </form>

</aside>