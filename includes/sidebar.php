<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="assets/img/logo.png" alt="GuadalupeGO" class="sidebar-logo">
        <span class="sidebar-brand">Guadalupe<span style="color: var(--primary);">GO</span></span>
    </div>
    <button class="sidebar-toggle" onclick="toggleSidebar()" title="Toggle menu">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'dashboard' ? 'active' : ''; ?>">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </span>
            <span class="sidebar-text">Dashboard</span>
        </a>
        <a href="lugares.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'lugares' ? 'active' : ''; ?>">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
            <span class="sidebar-text">Lugares</span>
            <span class="sidebar-badge" id="badge-lugares" style="display:none;"></span>
        </a>
        <a href="eventos.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'eventos' ? 'active' : ''; ?>">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </span>
            <span class="sidebar-text">Eventos</span>
        </a>
        <a href="categorias.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'categorias' ? 'active' : ''; ?>">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
            </span>
            <span class="sidebar-text">Categorias</span>
        </a>
        <a href="resenas.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'resenas' ? 'active' : ''; ?>">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            </span>
            <span class="sidebar-text">Resenas</span>
        </a>
        <a href="reportes.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'reportes' ? 'active' : ''; ?>">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
            </span>
            <span class="sidebar-text">Reportes</span>
            <span class="sidebar-badge" id="badge-reportes" style="display:none;"></span>
        </a>
        <a href="usuarios.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'usuarios' ? 'active' : ''; ?>">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <span class="sidebar-text">Usuarios</span>
        </a>
        <a href="fotos.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'fotos' ? 'active' : ''; ?>">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </span>
            <span class="sidebar-text">Fotos</span>
        </a>
        <a href="emergencias.php" class="sidebar-item <?php echo ($currentPage ?? '') === 'emergencias' ? 'active' : ''; ?>">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </span>
            <span class="sidebar-text">Emergencias</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
            <span class="sidebar-text"><?php echo sanitizar($_SESSION['usuario']['nombre'] ?? ''); ?></span>
        </div>
        <a href="index.php?action=logout" class="sidebar-item">
            <span class="sidebar-icon">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </span>
            <span class="sidebar-text">Cerrar sesion</span>
        </a>
    </div>
</aside>
