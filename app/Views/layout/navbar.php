<nav class="navbar navbar-expand-lg sticky-top" style="background: #ffffff; border-bottom: 1px solid #e0d8cc; padding: 12px 0; font-family: 'Poppins', sans-serif; z-index: 1030;">
    <div class="container-fluid px-md-5">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="/" style="font-weight: 700; color: #3f4a3c; font-size: 30px;">
            <span style="font-size: 30px; margin-right: 8px; display: inline-flex; align-items: center; justify-content: center; background: rgba(63, 74, 60, 0.1); border-radius: 50%; width: 40px; height: 40px;">🥗</span>
            Semarang Food Explorer
        </a>
        
        <!-- Toggle button for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="border: none; padding: 5px;">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center" style="gap: 15px;">
                <li class="nav-item">
                    <a class="nav-link-custom" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom" href="/about">About</a>
                </li>
                
                <?php if (session()->get('logged_in')): ?>
                    <li class="nav-item">
                        <a class="nav-link-custom" href="/place/create">Add Place</a>
                    </li>
                    <?php if (session()->get('role') == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link-custom" href="/pending-places">Pending Places</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-custom" href="/dashboard">Dashboard</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item ms-lg-2">
                        <a class="btn-nav-action" href="/logout" style="background: #d6cbb8; color: #3f4a3c;">
                            Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-2">
                        <a class="btn-nav-action" href="/login" style="background: #3f4a3c; color: #f5f1e8;">
                            <span style="font-size: 14px; margin-right: 5px;">➔</span> Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<style>
.nav-link-custom {
    color: #555555;
    text-decoration: none;
    font-size: 20px;
    font-weight: 500;
    transition: 0.2s;
    padding: 8px 16px;
    border-radius: 8px;
    display: inline-block;
}
.nav-link-custom:hover {
    color: #3f4a3c;
    background-color: rgba(63, 74, 60, 0.05);
}
.btn-nav-action {
    display: inline-block;
    padding: 8px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 20px;
    font-weight: 600;
    transition: 0.2s;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
}
.btn-nav-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.1);
    opacity: 0.9;
}
</style>