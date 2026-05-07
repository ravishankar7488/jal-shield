<div>
    <!-- Mobile Topbar -->
    <div class="js-topbar d-lg-none">
        <button class="js-menu-btn" onclick="toggleSidebar()">&#9776;</button>
        <div class="js-brand-mobile">
            <div class="js-logo-mobile">J</div>
            <span>Jal Shield</span>
        </div>
    </div>

    <!-- Overlay -->
    <div class="js-overlay" id="jsOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="js-sidebar" id="jsSidebar">
        <div class="js-sidebar-inner">
            <div class="js-brand">
                <div class="js-logo">
                    <span>J</span>
                </div>
                <div class="js-brand-text">
                    <h3>Jal Shield</h3>
                    <p>Management Panel</p>
                </div>
            </div>

                        <nav class="js-nav">
                <a href="/orders" class="js-link {{ request()->is('orders') ? 'active' : '' }}">
                    <span class="js-icon">&#128196;</span>
                    <span>Orders</span>
                </a>

                <a href="/orders/create" class="js-link {{ request()->is('orders/create') ? 'active' : '' }}">
                    <span class="js-icon">&#43;</span>
                    <span>Create Order</span>
                </a>

                <a href="/all-partners" class="js-link {{ request()->is('all-partners') || request()->is('edit-partner/*') ? 'active' : '' }}">
                    <span class="js-icon">&#128101;</span>
                    <span>Partners</span>
                </a>

                <a href="/warranties" class="js-link {{ request()->is('warranties') || request()->is('add-warranty') || request()->is('edit-warranty/*') ? 'active' : '' }}">
                    <span class="js-icon">&#128737;</span>
                    <span>Warranty</span>
                </a>

                <a href="/tickets" class="js-link {{ request()->is('tickets') ? 'active' : '' }}">
                    <span class="js-icon">&#127915;</span>
                    <span>Tickets</span>
                </a>

                <a href="/partner/register" class="js-link {{ request()->is('partner/register') ? 'active' : '' }}">
                    <span class="js-icon">&#43;</span>
                    <span>Create Partner</span>
                </a>
            </nav>

<div class="js-sidebar-footer">
    <a href="javascript:void(0)" onclick="confirmLogout()" class="js-link" style="background-color:pink; ">
    <span class="js-icon">&#128682;</span>
    <span>Logout</span>
</a>

    <!-- <div class="js-footer-card">
        <h6>Jal Shield</h6>
        <p>Smart water protection and service tracking panel.</p>
    </div>
</div> -->

            </div>
        </div>
    </aside>
</div>

<style>
    * {
        box-sizing: border-box;
    }

    .js-topbar {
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

    .js-menu-btn {
        border: none;
        background: #0f172a;
        color: #fff;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        font-size: 20px;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
    }

    .js-brand-mobile {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        color: #0f172a;
        font-size: 18px;
    }

    .js-logo-mobile {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: linear-gradient(135deg, #0077b6, #00b4d8);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        box-shadow: 0 8px 20px rgba(0, 119, 182, 0.25);
    }

    .js-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        opacity: 0;
        visibility: hidden;
        transition: 0.3s ease;
        z-index: 1090;
    }

    .js-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .js-sidebar {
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

    .js-sidebar-inner {
        height: 100%;
        display: flex;
        flex-direction: column;
        padding: 24px 18px;
    }

    .js-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 8px 8px 24px 8px;
        border-bottom: 1px solid #eef2f7;
        margin-bottom: 24px;
    }

    .js-logo {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: linear-gradient(135deg, #0077b6, #00b4d8);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        font-weight: 800;
        box-shadow: 0 12px 24px rgba(0, 119, 182, 0.25);
        flex-shrink: 0;
    }

    .js-brand-text h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: 0.3px;
    }

    .js-brand-text p {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748b;
    }

    .js-nav {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .js-link {
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        color: #1e293b;
        background: #ffffff;
        padding: 14px 16px;
        border-radius: 16px;
        font-size: 17px;
        font-weight: 600;
        border: 1px solid #edf2f7;
        transition: all 0.25s ease;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.03);
    }

    .js-link:hover {
        background: linear-gradient(135deg, #0077b6, #0096c7);
        color: #fff;
        transform: translateX(4px);
        box-shadow: 0 14px 26px rgba(0, 119, 182, 0.22);
        border-color: transparent;
    }

    .js-link.active {
        background: linear-gradient(135deg, #0077b6, #0096c7);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 14px 26px rgba(0, 119, 182, 0.22);
    }

    .js-icon {
        width: 18px;
        text-align: center;
        font-size: 14px;
        opacity: 0.9;
    }

    .js-sidebar-footer {
        margin-top: auto;
        padding-top: 24px;
    }

    .js-logout-link {
        margin-bottom: 14px;
    }

    .js-footer-card {
        background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
        border: 1px solid #dbeafe;
        border-radius: 20px;
        padding: 16px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
    }

    .js-footer-card h6 {
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }

    .js-footer-card p {
        margin: 0;
        font-size: 13px;
        line-height: 1.6;
        color: #475569;
    }

    @media (max-width: 991.98px) {
        .js-sidebar {
            transform: translateX(-100%);
        }

        .js-sidebar.show {
            transform: translateX(0);
        }
    }

    @media (min-width: 992px) {
        .js-topbar,
        .js-overlay {
            display: none;
        }
    }
</style>
                            
<script>
    function toggleSidebar() {
        document.getElementById('jsSidebar').classList.toggle('show');
        document.getElementById('jsOverlay').classList.toggle('show');
    }
    function confirmLogout() {
        let confirmAction = confirm("Are you sure you want to logout?");

        if (confirmAction) {
            window.location.href = "/admin/logout";
        }
    }
</script>                 
