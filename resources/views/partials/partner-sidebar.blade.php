<div>
    <div class="ps-topbar d-lg-none">
        <button class="ps-menu-btn" onclick="togglePartnerSidebar()">&#9776;</button>
        <div class="ps-brand-mobile">
            <div class="ps-logo-mobile">J</div>
            <span>Partner Panel</span>
        </div>
    </div>

    <div class="ps-overlay" id="psOverlay" onclick="togglePartnerSidebar()"></div>

    <aside class="ps-sidebar" id="psSidebar">
        <div class="ps-sidebar-inner">
            <div class="ps-brand">
                <div class="ps-logo">J</div>
                <div>
                    <h3>Jal Shield</h3>
                    <p>{{ $partner->name ?? 'Partner' }}</p>
                </div>
            </div>

            <nav class="ps-nav">
                <a href="/partner/dashboard" class="ps-link {{ request()->is('partner/dashboard') ? 'active' : '' }}">
                    <span class="ps-icon"><i class="fa-solid fa-chart-line"></i></span>
                    <span>Dashboard</span>
                </a>
                <a href="/partner/customers/create" class="ps-link {{ request()->is('partner/customers/create') ? 'active' : '' }}">
                    <span class="ps-icon"><i class="fa-solid fa-user-plus"></i></span>
                    <span>Create Customer</span>
                </a>
                <a href="/partner/customers" class="ps-link {{ request()->is('partner/customers') ? 'active' : '' }}">
                    <span class="ps-icon"><i class="fa-solid fa-users"></i></span>
                    <span>Customers</span>
                </a>
                <a href="/partner/orders/create" class="ps-link {{ request()->is('partner/orders/create') ? 'active' : '' }}">
                    <span class="ps-icon"><i class="fa-solid fa-file-circle-plus"></i></span>
                    <span>Create Order</span>
                </a>
                <a href="/partner/orders" class="ps-link {{ request()->is('partner/orders') ? 'active' : '' }}">
                    <span class="ps-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                    <span>Orders & Status</span>
                </a>
            </nav>

            <div class="ps-sidebar-footer">
                <a href="/partner/logout" class="ps-link ps-logout">
                    <span class="ps-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </aside>
</div>

<style>
    * {
        box-sizing: border-box;
    }

    .ps-topbar {
        height: 68px;
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 16px;
        position: sticky;
        top: 0;
        z-index: 1050;
    }

    .ps-menu-btn {
        border: none;
        background: #0f172a;
        color: #fff;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        font-size: 20px;
        cursor: pointer;
    }

    .ps-brand-mobile {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }

    .ps-logo-mobile,
    .ps-logo {
        background: linear-gradient(135deg, #0077b6, #00b4d8);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        box-shadow: 0 12px 24px rgba(0, 119, 182, 0.25);
    }

    .ps-logo-mobile {
        width: 38px;
        height: 38px;
        border-radius: 12px;
    }

    .ps-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        opacity: 0;
        visibility: hidden;
        transition: 0.3s ease;
        z-index: 1090;
    }

    .ps-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .ps-sidebar {
        width: 285px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        border-right: 1px solid #e5e7eb;
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.08);
        z-index: 1100;
        transition: transform 0.3s ease;
    }

    .ps-sidebar-inner {
        height: 100%;
        display: flex;
        flex-direction: column;
        padding: 24px 18px;
    }

    .ps-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 8px 8px 24px;
        border-bottom: 1px solid #eef2f7;
        margin-bottom: 24px;
    }

    .ps-logo {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        font-size: 26px;
        flex-shrink: 0;
    }

    .ps-brand h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
    }

    .ps-brand p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .ps-nav {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ps-link {
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        color: #1e293b;
        background: #ffffff;
        padding: 14px 16px;
        border-radius: 16px;
        font-size: 16px;
        font-weight: 700;
        border: 1px solid #edf2f7;
        transition: all 0.25s ease;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.03);
    }

    .ps-link:hover,
    .ps-link.active {
        background: linear-gradient(135deg, #0077b6, #0096c7);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 14px 26px rgba(0, 119, 182, 0.22);
    }

    .ps-icon {
        width: 20px;
        text-align: center;
    }

    .ps-sidebar-footer {
        margin-top: auto;
        padding-top: 24px;
    }

    .ps-logout {
        background: #fee2e2;
        color: #991b1b;
    }

    @media (max-width: 991.98px) {
        .ps-sidebar {
            transform: translateX(-100%);
        }

        .ps-sidebar.show {
            transform: translateX(0);
        }
    }

    @media (min-width: 992px) {
        .ps-topbar,
        .ps-overlay {
            display: none;
        }
    }
</style>

<script>
    function togglePartnerSidebar() {
        document.getElementById('psSidebar').classList.toggle('show');
        document.getElementById('psOverlay').classList.toggle('show');
    }
</script>
