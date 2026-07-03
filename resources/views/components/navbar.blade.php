<div class="topbar">
    <h3>@yield('')</h3>
    <span>Halo, {{ auth()->user()->name ?? 'User' }}</span>
</div>