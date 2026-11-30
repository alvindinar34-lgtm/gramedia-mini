<style>
    .app-navbar {
        position: fixed;
        z-index: 9999;
        inset: 0 0 auto;
        min-height: 72px;
        background: #fff;
        box-shadow: 0 2px 12px rgba(24, 36, 51, 0.08);
    }

    body {
        padding-top: 72px;
    }

    .app-navbar .container-xl {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        min-height: 72px;
    }

    .app-navbar__brand {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        flex: 0 0 auto;
        margin: 0;
        color: #263445;
        font-size: 1.15rem;
        font-weight: 600;
        text-decoration: none;
    }

    .app-navbar__brand-image {
        width: 110px;
        height: 32px;
        object-fit: contain;
    }

    .app-navbar__content {
        flex: 1 1 auto;
        min-width: 0;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
    }

    .app-navbar__main {
        display: flex;
        flex: 1 1 auto;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        min-width: 0;
    }

    .app-navbar__admin-links {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .app-navbar__admin-links .nav-link {
        padding: 0.6rem 0.75rem;
        border-radius: 0.5rem;
        color: #526174;
        white-space: nowrap;
    }

    .app-navbar__admin-links .nav-link:hover,
    .app-navbar__admin-links .nav-item.active .nav-link {
        background: #f1f5f9;
        color: #206bc4;
    }

    .app-navbar__category {
        flex: 0 0 auto;
        padding: 0.65rem 1rem;
        border: 0;
        border-radius: 0.65rem;
        background: #f5f7fa;
        color: #344054;
        font-weight: 600;
    }

    .app-navbar__category-menu {
        width: min(840px, 90vw);
        padding: 1rem;
        border: 1px solid #e8edf3;
        border-radius: 0.9rem;
        box-shadow: 0 1rem 2rem rgba(24, 36, 51, 0.12);
    }

    .app-navbar__category-card {
        border-color: #edf0f4;
        border-radius: 0.75rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    }

    .app-navbar__category-card:hover {
        transform: translateY(-2px);
        border-color: #b8d4f5;
        box-shadow: 0 0.5rem 1rem rgba(24, 36, 51, 0.08);
    }

    .app-navbar__search {
        flex: 1 1 420px;
        width: 100%;
        max-width: 500px;
        min-width: 180px;
        margin: 0;
    }

    .app-navbar__search .form-control {
        height: 42px;
        padding-right: 2.75rem;
        padding-left: 1rem;
        border-color: #e2e8f0;
        border-radius: 999px;
        background: #fff;
    }

    .app-navbar__search .form-control:focus {
        border-color: #9dc2ee;
        box-shadow: 0 0 0 0.2rem rgba(32, 107, 196, 0.12);
    }

    .app-navbar__search .input-icon-addon {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        color: #718096;
    }

    .app-navbar__search .icon {
        width: 20px;
        height: 20px;
    }

    .app-navbar__cart {
        display: inline-flex;
        width: 42px;
        height: 42px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        color: #344054;
    }

    .app-navbar__cart:hover {
        background: #f1f5f9;
        color: #206bc4;
    }

    .app-navbar__actions {
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 0.5rem;
        white-space: nowrap;
    }

    .app-navbar__actions .btn {
        min-height: 40px;
        padding: 0.55rem 1rem;
        border-radius: 0.6rem;
        font-weight: 600;
    }

    @media (max-width: 767.98px) {
        .app-navbar .container-xl {
            flex-wrap: wrap;
            gap: 0.75rem;
            padding-top: 0.6rem;
            padding-bottom: 0.6rem;
        }

        .app-navbar__brand {
            margin-right: auto;
        }

        .app-navbar__content {
            flex-basis: 100%;
            padding: 0.5rem 0 0.75rem;
        }

        .app-navbar__main {
            align-items: stretch;
            flex-direction: column;
            gap: 0.65rem;
        }

        .app-navbar__admin-links {
            align-items: stretch;
            flex-direction: column;
        }

        .app-navbar__search {
            max-width: none;
            min-width: 0;
        }

        .app-navbar__category-menu {
            width: min(840px, calc(100vw - 2rem));
        }

        .app-navbar__actions {
            margin-top: 0.75rem;
        }
    }

    @media (max-width: 420px) {
        .app-navbar__brand-image {
            width: 84px;
        }

        .app-navbar__actions .btn {
            padding-right: 0.75rem;
            padding-left: 0.75rem;
        }
    }
</style>

<header class="navbar navbar-expand-md d-print-none app-navbar">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
            aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <a href="{{ route('home') }}" aria-label="Ebooks" class="navbar-brand app-navbar__brand">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTfj9hp3HOViAnrg8F47GnaATetdnm8YezaWv_o_dMSjg&s=10"
                width="110" height="32" alt="Logo Ebooks" class="navbar-brand-image app-navbar__brand-image">
            <span>Ebooks</span>
        </a>

        <div class="collapse navbar-collapse app-navbar__content" id="navbar-menu">
            <nav class="app-navbar__main" aria-label="Navigasi utama">
                @if (Auth::check() && Auth::user()->role == 'admin')
                    <ul class="app-navbar__admin-links">
                        <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard Admin</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('admin.book-categories.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.book-categories.index') }}" class="nav-link">Kategori Buku</a>
                        </li>
                        <li
                            class="nav-item {{ request()->routeIs('admin.subscription-packages.index') ? 'active' : '' }}">
                            <a href="{{ route('admin.subscription-packages.index') }}" class="nav-link">Paket
                                Langganan</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.books.index') }}" class="nav-link">Buku</a>
                        </li>
                    </ul>
                @else
                    <div class="dropdown">
                        <button class="btn dropdown-toggle app-navbar__category" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Kategori
                        </button>

                        <div class="dropdown-menu app-navbar__category-menu">
                            <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-4 g-2">
                                @forelse ($navbarCategories as $category)
                                    <div class="col">
                                        <a href="{{ route('categories.show', $category) }}"
                                            class="card h-100 text-decoration-none text-dark app-navbar__category-card">
                                            <div class="card-body text-center py-4">
                                                {{ $category->name }}
                                            </div>
                                        </a>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <p class="text-center mb-0">Belum ada kategori.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('search') }}" class="input-icon app-navbar__search">
                        <input type="text" name="q" value="{{ request('q') }}"
                            class="form-control form-control-rounded"
                            placeholder="Cari judul, produk, buku, penulis..." />
                        <button type="submit" class="input-icon-addon btn border-0 p-0 bg-transparent"
                            aria-label="Cari">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <circle cx="10" cy="10" r="7" />
                                <line x1="21" y1="21" x2="15" y2="15" />
                            </svg>
                        </button>
                    </form>

                    <a href="{{ route('carts') }}" class="btn app-navbar__cart" aria-label="Keranjang"
                        title="Keranjang">
                        <i class="fa-solid fa-cart-arrow-down fs-3" aria-hidden="true"></i>
                    </a>
                @endif
            </nav>

            <div class="app-navbar__actions">
                @if (Auth::check())
                    <a href="{{ route('purchase-history') }}" class="btn btn-outline-primary">
                        <i class="fa-solid fa-user me-1" aria-hidden="true"></i> Profil
                    </a>
                    <a href="{{ route('logout') }}" class="btn btn-danger">
                        <i class="fa-solid fa-right-from-bracket me-1" aria-hidden="true"></i> Logout
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-light">Daftar</a>
                @endif
            </div>
        </div>
    </div>
</header>
