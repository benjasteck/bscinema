<aside class="sidenav-container">
    <h1 class="sidenav-title">Admin page</h1>

    <!-- Overview -->
    <div class="sidenav-group">
        <span class="group-label">OVERVIEW</span>
        <a href="/cinema/views/admin.php" class="nav-btn <?= $currentPage === 'admin' ? 'active' : '' ?>">Dashboard</a>
    </div>

    <!-- Bookings -->
    <div class="sidenav-group">
        <span class="group-label">Bookings</span>
        <a href="/cinema/views/adminpages/bookings.php"
            class="nav-btn <?= $currentPage === 'bookings' ? 'active' : '' ?>">Booking overview</a>
        <a href="/cinema/views/adminpages/invoices.php"
            class="nav-btn <?= $currentPage === 'invoices' ? 'active' : '' ?>">Invoices</a>
    </div>

    <!-- Program -->
    <div class="sidenav-group">
        <span class="group-label">Program</span>
        <a href="/cinema/views/adminpages/filmsAdmin.php"
            class="nav-btn <?= $currentPage === 'films' ? 'active' : '' ?>">Films</a>
        <a href="/cinema/views/adminpages/showings.php"
            class="nav-btn <?= $currentPage === 'showings' ? 'active' : '' ?>">Showings</a>

    </div>

    <!-- Content -->
    <div class="sidenav-group">
        <span class="group-label">Content</span>
        <a href="/cinema/views/adminpages/news.php"
            class="nav-btn <?= $currentPage === 'news' ? 'active' : '' ?>">News</a>
        <a href="/cinema/views/adminpages/company.php"
            class="nav-btn <?= $currentPage === 'company' ? 'active' : '' ?>">Company info</a>
    </div>
    <div class="sidenav-group">
        <form action="/cinema/index.php" method="POST">
            <button type="submit" name="logout" class="nav-btn">
                Log out
            </button>
        </form>
    </div>

</aside>