<aside class="sidebar">

    <h2>GiziBalita</h2>

    <ul>

        {{-- DASHBOARD --}}
        <li class="{{ request()->is('dashboard') ? 'active' : '' }}">
            <a href="/dashboard">
                Dashboard
            </a>
        </li>

        {{-- DATA LATIH --}}
        <li class="{{ request()->is('data-latih*') ? 'active' : '' }}">
            <a href="/data-latih">
                Data Latih
            </a>
        </li>

        {{-- DATA UJI --}}
        <li class="{{ request()->is('data-uji*') ? 'active' : '' }}">
            <a href="/data-uji">
                Data Uji
            </a>
        </li>

        {{-- HASIL KLASIFIKASI --}}
        <li class="{{ request()->is('klasifikasi*') ? 'active' : '' }}">
            <a href="/klasifikasi">
                Hasil Klasifikasi
            </a>
        </li>

        {{-- LOGOUT --}}
        <li>

            <form 
                action="/logout" 
                method="POST"
                onsubmit="return confirm('Apakah Anda yakin ingin keluar dari sistem?')"
            >

                @csrf
                <button type="submit" class="logout-btn">
                Logout
                </button>

            </form>

        </li>

    </ul>

</aside>