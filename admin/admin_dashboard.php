/* ═══════════════════════════════════════════════════════════════
   NepalTravels Admin — Redesigned CSS
   Palette: Deep Slate sidebar · Warm Canvas · Saffron accent · Emerald positive
   Type: DM Sans (UI) + Playfair Display (display)
   ═══════════════════════════════════════════════════════════════ */

@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;900&display=swap');

/* ── Tokens ─────────────────────────────────────────────────── */
:root {
  /* Surfaces */
  --surface-bg:        #f7f6f3;
  --surface-card:      #ffffff;
  --surface-card-alt:  #fafaf8;
  --surface-hover:     #f1f0ec;

  /* Sidebar */
  --sidebar-bg:        #0d1117;
  --sidebar-border:    rgba(255,255,255,0.06);
  --sidebar-text:      #94a3b8;
  --sidebar-text-active: #ffffff;
  --sidebar-accent:    #f59e0b;

  /* Borders */
  --border:            #e8e5de;
  --border-strong:     #d1cdc3;

  /* Text */
  --text-primary:      #1a1814;
  --text-secondary:    #6b6760;
  --text-muted:        #9ca3a0;

  /* Accent palette */
  --saffron:           #f59e0b;
  --saffron-light:     rgba(245,158,11,0.12);
  --saffron-dark:      #b45309;
  --emerald:           #059669;
  --emerald-light:     rgba(5,150,105,0.10);
  --ruby:              #dc2626;
  --ruby-light:        rgba(220,38,38,0.10);
  --cobalt:            #2563eb;
  --cobalt-light:      rgba(37,99,235,0.10);
  --violet:            #7c3aed;
  --violet-light:      rgba(124,58,237,0.10);
  --amber:             #f59e0b;

  /* Radii */
  --r-sm:   8px;
  --r-md:   12px;
  --r-lg:   16px;
  --r-xl:   22px;

  /* Shadows */
  --shadow-xs:  0 1px 2px rgba(0,0,0,0.04);
  --shadow-sm:  0 2px 8px rgba(0,0,0,0.06);
  --shadow-md:  0 4px 20px rgba(0,0,0,0.08);
  --shadow-lg:  0 8px 32px rgba(0,0,0,0.12);

  /* Transitions */
  --ease: cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

/* ── Reset ──────────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html { font-size: 16px; -webkit-font-smoothing: antialiased; }

body {
  font-family: 'DM Sans', system-ui, sans-serif;
  background: var(--surface-bg);
  color: var(--text-primary);
  line-height: 1.5;
  min-height: 100vh;
}

/* ═══════════════════════════════════════════════════════════════
   LAYOUT
   ═══════════════════════════════════════════════════════════════ */
.admin-layout {
  display: flex;
  min-height: 100vh;
}

.admin-main {
  flex: 1;
  display: flex;
  flex-direction: column;
  min-width: 0;
  overflow: hidden;
}

.admin-content {
  flex: 1;
  padding: 28px 32px 48px;
  max-width: 1400px;
  width: 100%;
  margin: 0 auto;
}

/* ═══════════════════════════════════════════════════════════════
   SIDEBAR
   ═══════════════════════════════════════════════════════════════ */
.admin-sidebar {
  width: 240px;
  flex-shrink: 0;
  background: var(--sidebar-bg);
  display: flex;
  flex-direction: column;
  position: sticky;
  top: 0;
  height: 100vh;
  overflow-y: auto;
  overflow-x: hidden;
  /* Topographic SVG pattern — subtle terrain texture */
  background-image:
    url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100'%3E%3Cpath d='M0 50 Q25 30 50 50 T100 50' fill='none' stroke='rgba(255,255,255,0.025)' stroke-width='1'/%3E%3Cpath d='M0 65 Q25 45 50 65 T100 65' fill='none' stroke='rgba(255,255,255,0.02)' stroke-width='1'/%3E%3Cpath d='M0 35 Q25 15 50 35 T100 35' fill='none' stroke='rgba(255,255,255,0.02)' stroke-width='1'/%3E%3C/svg%3E");
}

.sidebar-logo {
  padding: 24px 20px 20px;
  border-bottom: 1px solid var(--sidebar-border);
}

.sidebar-logo a {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
}

.sidebar-logo-icon {
  width: 36px;
  height: 36px;
  background: linear-gradient(135deg, var(--saffron), #fb923c);
  border-radius: var(--r-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.sidebar-logo-text {
  font-family: 'Playfair Display', serif;
  font-size: 15px;
  font-weight: 700;
  color: #fff;
  line-height: 1.2;
  letter-spacing: -0.2px;
}

.sidebar-logo-sub {
  font-family: 'DM Sans', sans-serif;
  font-size: 10px;
  font-weight: 500;
  color: var(--sidebar-text);
  letter-spacing: 0.8px;
  text-transform: uppercase;
}

.sidebar-nav {
  flex: 1;
  padding: 16px 12px;
}

.sidebar-section-label {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
  color: rgba(255,255,255,0.25);
  padding: 12px 8px 6px;
}

.sidebar-link {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 10px;
  border-radius: var(--r-sm);
  text-decoration: none;
  font-size: 13.5px;
  font-weight: 500;
  color: var(--sidebar-text);
  transition: all 0.15s var(--ease);
  margin-bottom: 2px;
}

.sidebar-link i { font-size: 17px; flex-shrink: 0; }

.sidebar-link:hover {
  background: rgba(255,255,255,0.07);
  color: #e2e8f0;
}

.sidebar-link.active {
  background: rgba(245,158,11,0.15);
  color: var(--saffron);
  font-weight: 600;
}

.sidebar-link.active i { color: var(--saffron); }

.sidebar-badge {
  margin-left: auto;
  background: var(--saffron);
  color: #000;
  font-size: 10px;
  font-weight: 800;
  padding: 2px 7px;
  border-radius: 20px;
  line-height: 1.4;
}

.sidebar-footer {
  padding: 16px 12px;
  border-top: 1px solid var(--sidebar-border);
}

.sidebar-user {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px;
  border-radius: var(--r-sm);
  cursor: pointer;
  transition: background 0.15s;
}
.sidebar-user:hover { background: rgba(255,255,255,0.06); }

.sidebar-avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--cobalt), var(--violet));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  font-weight: 800;
  color: #fff;
  flex-shrink: 0;
}

.sidebar-user-name {
  font-size: 13px;
  font-weight: 600;
  color: #e2e8f0;
}

.sidebar-user-role {
  font-size: 11px;
  color: var(--sidebar-text);
}

/* ═══════════════════════════════════════════════════════════════
   TOP NAV
   ═══════════════════════════════════════════════════════════════ */
.admin-topnav {
  background: var(--surface-card);
  border-bottom: 1px solid var(--border);
  padding: 0 32px;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  position: sticky;
  top: 0;
  z-index: 100;
}

.topnav-search {
  display: flex;
  align-items: center;
  gap: 8px;
  background: var(--surface-bg);
  border: 1px solid var(--border);
  border-radius: var(--r-sm);
  padding: 7px 14px;
  font-size: 13px;
  color: var(--text-secondary);
  min-width: 220px;
  cursor: pointer;
  transition: border-color 0.15s;
}
.topnav-search:hover { border-color: var(--border-strong); }
.topnav-search i { font-size: 15px; }

.topnav-actions {
  display: flex;
  align-items: center;
  gap: 8px;
}

.topnav-btn {
  width: 36px;
  height: 36px;
  border-radius: var(--r-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  background: transparent;
  border: none;
  cursor: pointer;
  color: var(--text-secondary);
  font-size: 18px;
  transition: all 0.15s;
  position: relative;
  text-decoration: none;
}
.topnav-btn:hover { background: var(--surface-hover); color: var(--text-primary); }

.topnav-notif-dot {
  position: absolute;
  top: 6px; right: 6px;
  width: 7px; height: 7px;
  background: var(--ruby);
  border-radius: 50%;
  border: 2px solid var(--surface-card);
}

/* ═══════════════════════════════════════════════════════════════
   PAGE HEADER
   ═══════════════════════════════════════════════════════════════ */
.page-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 28px;
}

.page-header-left h1 {
  font-family: 'Playfair Display', serif;
  font-size: 26px;
  font-weight: 700;
  color: var(--text-primary);
  letter-spacing: -0.5px;
  line-height: 1.2;
}

.page-header-left p {
  font-size: 13.5px;
  color: var(--text-secondary);
  margin-top: 4px;
  font-weight: 400;
}

/* ── Breadcrumb ──────────────────────────────────────────────── */
.breadcrumb {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  color: var(--text-muted);
  margin-bottom: 6px;
}
.breadcrumb a { color: var(--text-muted); text-decoration: none; }
.breadcrumb a:hover { color: var(--text-primary); }
.breadcrumb i { font-size: 12px; }

/* ═══════════════════════════════════════════════════════════════
   BUTTONS
   ═══════════════════════════════════════════════════════════════ */
.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--text-primary);
  color: #fff;
  padding: 9px 18px;
  border-radius: var(--r-sm);
  font-size: 13.5px;
  font-weight: 600;
  text-decoration: none;
  border: none;
  cursor: pointer;
  transition: all 0.15s var(--ease);
  white-space: nowrap;
}
.btn-primary:hover {
  background: #2d2a25;
  transform: translateY(-1px);
  box-shadow: var(--shadow-md);
}

.btn-secondary {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--surface-card);
  color: var(--text-primary);
  padding: 8px 16px;
  border-radius: var(--r-sm);
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  border: 1px solid var(--border);
  cursor: pointer;
  transition: all 0.15s var(--ease);
  white-space: nowrap;
}
.btn-secondary:hover {
  background: var(--surface-hover);
  border-color: var(--border-strong);
}

.btn-danger {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--ruby-light);
  color: var(--ruby);
  padding: 8px 16px;
  border-radius: var(--r-sm);
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  border: 1px solid rgba(220,38,38,0.2);
  cursor: pointer;
  transition: all 0.15s;
}
.btn-danger:hover { background: var(--ruby); color: #fff; }

/* ═══════════════════════════════════════════════════════════════
   TODAY BANNER (Live Clock)
   ═══════════════════════════════════════════════════════════════ */
.today-banner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: var(--text-primary);
  border-radius: var(--r-lg);
  padding: 20px 26px;
  margin-bottom: 22px;
  gap: 20px;
  flex-wrap: wrap;
  position: relative;
  overflow: hidden;
}

/* Mountain silhouette accent */
.today-banner::after {
  content: '';
  position: absolute;
  right: 0; bottom: 0;
  width: 260px; height: 100%;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 260 80'%3E%3Cpolygon points='0,80 60,20 100,45 140,0 180,35 220,15 260,40 260,80' fill='rgba(255,255,255,0.035)'/%3E%3C/svg%3E");
  background-size: cover;
  background-position: bottom;
  pointer-events: none;
}

.today-clock-side {
  display: flex;
  align-items: center;
  gap: 16px;
  position: relative;
  z-index: 1;
}

.today-clock-icon {
  width: 44px; height: 44px;
  border-radius: var(--r-sm);
  background: rgba(245,158,11,0.15);
  display: flex; align-items: center; justify-content: center;
  font-size: 22px;
  color: var(--saffron);
}

.today-date {
  font-size: 11px;
  color: rgba(255,255,255,0.45);
  font-weight: 600;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  margin-bottom: 3px;
}

.today-time {
  font-size: 30px;
  font-weight: 800;
  color: #fff;
  letter-spacing: -1.5px;
  font-variant-numeric: tabular-nums;
  line-height: 1;
}

.today-chips {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  position: relative;
  z-index: 1;
}

.today-chip {
  background: rgba(255,255,255,0.07);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: var(--r-md);
  padding: 12px 20px;
  min-width: 128px;
}

.today-chip-label {
  font-size: 10px;
  color: rgba(255,255,255,0.45);
  font-weight: 700;
  letter-spacing: 0.6px;
  text-transform: uppercase;
  margin-bottom: 6px;
}

.today-chip-val {
  font-size: 22px;
  font-weight: 800;
  color: #fff;
  line-height: 1;
  letter-spacing: -0.5px;
}

.today-chip-val.accent { color: var(--saffron); }

/* ═══════════════════════════════════════════════════════════════
   QUICK ACTION CARDS
   ═══════════════════════════════════════════════════════════════ */
.quick-actions-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  margin-bottom: 24px;
}

.qa-card {
  background: var(--surface-card);
  border: 1px solid var(--border);
  border-radius: var(--r-md);
  padding: 18px 16px;
  display: flex;
  align-items: center;
  gap: 13px;
  text-decoration: none;
  color: inherit;
  transition: all 0.18s var(--ease);
  box-shadow: var(--shadow-xs);
}

.qa-card:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
  border-color: var(--border-strong);
}

.qa-icon {
  width: 42px; height: 42px;
  border-radius: var(--r-sm);
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
  transition: transform 0.18s;
}
.qa-card:hover .qa-icon { transform: scale(1.08); }

.qa-blue   .qa-icon { background: var(--cobalt-light);  color: var(--cobalt); }
.qa-green  .qa-icon { background: var(--emerald-light); color: var(--emerald); }
.qa-purple .qa-icon { background: var(--violet-light);  color: var(--violet); }
.qa-amber  .qa-icon { background: var(--saffron-light); color: var(--saffron-dark); }

.qa-label {
  font-size: 11px;
  color: var(--text-muted);
  font-weight: 600;
  letter-spacing: 0.2px;
  margin-bottom: 2px;
}

.qa-title {
  font-size: 14px;
  font-weight: 700;
  color: var(--text-primary);
}

.qa-arrow {
  margin-left: auto;
  font-size: 15px;
  color: var(--border-strong);
  transition: color 0.15s, transform 0.15s;
}
.qa-card:hover .qa-arrow {
  color: var(--text-secondary);
  transform: translateX(3px);
}

/* ═══════════════════════════════════════════════════════════════
   PENDING REVENUE ALERT
   ═══════════════════════════════════════════════════════════════ */
.revenue-alert {
  background: #fffbeb;
  border: 1.5px solid #fcd34d;
  border-left: 4px solid var(--saffron);
  border-radius: var(--r-md);
  padding: 16px 22px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 24px;
  flex-wrap: wrap;
}

.rev-alert-left {
  display: flex;
  align-items: center;
  gap: 14px;
}

.rev-alert-icon {
  width: 42px; height: 42px;
  border-radius: var(--r-sm);
  background: rgba(245,158,11,0.15);
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  color: var(--saffron-dark);
  flex-shrink: 0;
}

.rev-alert-title {
  font-size: 14px;
  font-weight: 700;
  color: #78350f;
  margin-bottom: 3px;
}

.rev-alert-sub {
  font-size: 12.5px;
  color: #92400e;
}

.rev-alert-amount {
  font-size: 26px;
  font-weight: 900;
  color: #78350f;
  letter-spacing: -0.5px;
}

.btn-alert-cta {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--saffron-dark);
  color: #fff;
  padding: 8px 16px;
  border-radius: var(--r-sm);
  font-size: 12.5px;
  font-weight: 700;
  text-decoration: none;
  transition: background 0.15s;
  white-space: nowrap;
}
.btn-alert-cta:hover { background: #92400e; }

/* ═══════════════════════════════════════════════════════════════
   STAT CARDS
   ═══════════════════════════════════════════════════════════════ */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 14px;
  margin-bottom: 24px;
}

.stat-card {
  background: var(--surface-card);
  border: 1px solid var(--border);
  border-radius: var(--r-md);
  padding: 20px 18px;
  position: relative;
  overflow: hidden;
  box-shadow: var(--shadow-xs);
  transition: all 0.18s var(--ease);
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-sm);
}

/* Left bar accent — cleaner than full colored card */
.stat-card::before {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 3px;
  border-radius: 0 2px 2px 0;
}

.stat-card.blue::before   { background: var(--cobalt); }
.stat-card.amber::before  { background: var(--saffron); }
.stat-card.green::before  { background: var(--emerald); }
.stat-card.red::before    { background: var(--ruby); }
.stat-card.purple::before { background: var(--violet); }
.stat-card.teal::before   { background: #0891b2; }

.stat-icon {
  width: 36px; height: 36px;
  border-radius: var(--r-sm);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px;
  margin-bottom: 14px;
}

.stat-card.blue   .stat-icon { background: var(--cobalt-light);  color: var(--cobalt); }
.stat-card.amber  .stat-icon { background: var(--saffron-light); color: var(--saffron-dark); }
.stat-card.green  .stat-icon { background: var(--emerald-light); color: var(--emerald); }
.stat-card.red    .stat-icon { background: var(--ruby-light);    color: var(--ruby); }
.stat-card.purple .stat-icon { background: var(--violet-light);  color: var(--violet); }
.stat-card.teal   .stat-icon { background: rgba(8,145,178,0.10); color: #0891b2; }

.stat-number {
  font-size: 22px;
  font-weight: 800;
  color: var(--text-primary);
  letter-spacing: -0.5px;
  line-height: 1;
  margin-bottom: 5px;
}

.stat-label {
  font-size: 11.5px;
  color: var(--text-muted);
  font-weight: 600;
  letter-spacing: 0.2px;
}

/* ═══════════════════════════════════════════════════════════════
   ADMIN CARD
   ═══════════════════════════════════════════════════════════════ */
.admin-card {
  background: var(--surface-card);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  box-shadow: var(--shadow-xs);
  overflow: hidden;
}

.admin-card-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 18px 22px 0;
  gap: 12px;
}

.admin-card-title {
  font-size: 15px;
  font-weight: 700;
  color: var(--text-primary);
}

.admin-card-sub {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 2px;
  font-weight: 500;
}

.admin-card-body {
  padding: 18px 22px 22px;
}

/* ═══════════════════════════════════════════════════════════════
   CHARTS
   ═══════════════════════════════════════════════════════════════ */
.dash-grid {
  display: grid;
  grid-template-columns: 1.2fr 1fr;
  gap: 20px;
  margin-bottom: 20px;
}

.chart-container {
  position: relative;
  height: 220px;
  width: 100%;
}

/* ═══════════════════════════════════════════════════════════════
   TOP PACKAGES LEADERBOARD
   ═══════════════════════════════════════════════════════════════ */
.leaderboard-list {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 13px;
}

.lb-item {
  display: flex;
  align-items: center;
  gap: 11px;
}

.lb-rank {
  width: 26px; height: 26px;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 11px;
  font-weight: 900;
  flex-shrink: 0;
  letter-spacing: 0;
}

.lb-rank.r1 { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #7c3a00; }
.lb-rank.r2 { background: linear-gradient(135deg, #94a3b8, #64748b); color: #fff; }
.lb-rank.r3 { background: linear-gradient(135deg, #cd7c3a, #a05c2c); color: #fff; }
.lb-rank.rN { background: var(--surface-hover); color: var(--text-muted); }

.lb-info { flex: 1; min-width: 0; }

.lb-name {
  font-size: 13px;
  font-weight: 700;
  color: var(--text-primary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin-bottom: 6px;
}

.lb-bar-wrap {
  height: 5px;
  background: var(--surface-hover);
  border-radius: 3px;
  overflow: hidden;
}

.lb-bar-fill {
  height: 100%;
  border-radius: 3px;
  transition: width 0.7s var(--ease);
}

.lb-bar-fill.c1 { background: linear-gradient(90deg, var(--cobalt), #818cf8); }
.lb-bar-fill.c2 { background: linear-gradient(90deg, var(--emerald), #34d399); }
.lb-bar-fill.c3 { background: linear-gradient(90deg, var(--saffron), #fb923c); }
.lb-bar-fill.c4 { background: linear-gradient(90deg, var(--violet), #a78bfa); }
.lb-bar-fill.c5 { background: linear-gradient(90deg, var(--ruby), #fb7185); }
.lb-bar-fill.c6 { background: linear-gradient(90deg, #0891b2, #06b6d4); }

.lb-count {
  font-size: 13px;
  font-weight: 800;
  color: var(--text-secondary);
  width: 28px;
  text-align: right;
  flex-shrink: 0;
}

/* ═══════════════════════════════════════════════════════════════
   TABLE
   ═══════════════════════════════════════════════════════════════ */
.table-wrap { overflow-x: auto; }

.admin-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13px;
}

.admin-table thead th {
  padding: 10px 16px;
  font-size: 11px;
  font-weight: 700;
  color: var(--text-muted);
  letter-spacing: 0.5px;
  text-transform: uppercase;
  background: var(--surface-bg);
  border-bottom: 1px solid var(--border);
  text-align: left;
  white-space: nowrap;
}

.admin-table tbody tr {
  border-bottom: 1px solid var(--border);
  transition: background 0.1s;
}

.admin-table tbody tr:last-child { border-bottom: none; }
.admin-table tbody tr:hover { background: var(--surface-bg); }

.admin-table td {
  padding: 12px 16px;
  color: var(--text-primary);
  vertical-align: middle;
}

/* ── Mini user cell ───────────────────────────────────────── */
.mini-user { display: flex; align-items: center; gap: 10px; }

.mini-avatar {
  width: 32px; height: 32px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--cobalt), var(--violet));
  display: flex; align-items: center; justify-content: center;
  font-size: 12px;
  font-weight: 800;
  color: #fff;
  flex-shrink: 0;
}

.td-name { font-size: 13px; font-weight: 600; color: var(--text-primary); }
.td-sub  { font-size: 11px; color: var(--text-muted); }

/* ═══════════════════════════════════════════════════════════════
   BADGES / STATUS PILLS
   ═══════════════════════════════════════════════════════════════ */
.badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 11.5px;
  font-weight: 700;
  white-space: nowrap;
}

.badge-pending   { background: #fef3c7; color: #92400e; }
.badge-confirmed { background: #d1fae5; color: #065f46; }
.badge-cancelled { background: #fee2e2; color: #991b1b; }
.badge-paid      { background: #d1fae5; color: #065f46; }
.badge-unpaid    { background: #fef3c7; color: #92400e; }
.badge-active    { background: var(--cobalt-light); color: var(--cobalt); }

/* ── Action buttons ─────────────────────────────────────────── */
.btn-action {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 30px; height: 30px;
  border-radius: var(--r-sm);
  border: none;
  cursor: pointer;
  font-size: 15px;
  text-decoration: none;
  transition: all 0.15s;
}

.btn-view   { background: var(--cobalt-light);   color: var(--cobalt); }
.btn-edit   { background: var(--saffron-light);  color: var(--saffron-dark); }
.btn-delete { background: var(--ruby-light);     color: var(--ruby); }
.btn-confirm{ background: var(--emerald-light);  color: var(--emerald); }

.btn-action:hover { filter: brightness(0.88); transform: scale(1.06); }

/* ═══════════════════════════════════════════════════════════════
   ACTIVITY LIST
   ═══════════════════════════════════════════════════════════════ */
.activity-list { list-style: none; display: flex; flex-direction: column; gap: 0; }

.activity-item {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 11px 0;
  border-bottom: 1px solid var(--border);
}
.activity-item:last-child { border-bottom: none; }

.activity-dot {
  width: 30px; height: 30px;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 13px;
  flex-shrink: 0;
  margin-top: 1px;
}

.activity-dot.user    { background: var(--cobalt-light);  color: var(--cobalt); }
.activity-dot.booking { background: var(--emerald-light); color: var(--emerald); }
.activity-dot.payment { background: var(--saffron-light); color: var(--saffron-dark); }

.activity-text {
  font-size: 13px;
  color: var(--text-primary);
  line-height: 1.4;
}

.activity-time {
  font-size: 11px;
  color: var(--text-muted);
  margin-top: 3px;
  font-weight: 500;
}

/* ═══════════════════════════════════════════════════════════════
   PROGRESS BARS
   ═══════════════════════════════════════════════════════════════ */
.progress-bar {
  height: 7px;
  background: var(--surface-hover);
  border-radius: 4px;
  overflow: hidden;
}

.progress-fill {
  height: 100%;
  border-radius: 4px;
  transition: width 0.8s var(--ease);
}

.fill-green { background: linear-gradient(90deg, var(--emerald), #34d399); }
.fill-amber { background: linear-gradient(90deg, var(--saffron), #fcd34d); }
.fill-blue  { background: linear-gradient(90deg, var(--cobalt), #60a5fa); }

/* ═══════════════════════════════════════════════════════════════
   ALERTS / FLASH
   ═══════════════════════════════════════════════════════════════ */
.admin-alert {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 13px 18px;
  border-radius: var(--r-sm);
  font-size: 13.5px;
  font-weight: 500;
  margin-bottom: 20px;
}

.alert-success {
  background: #d1fae5;
  color: #065f46;
  border: 1px solid #a7f3d0;
}

.alert-error {
  background: #fee2e2;
  color: #991b1b;
  border: 1px solid #fecaca;
}

/* ═══════════════════════════════════════════════════════════════
   EMPTY STATE
   ═══════════════════════════════════════════════════════════════ */
.empty-state {
  text-align: center;
  padding: 48px 24px;
  color: var(--text-muted);
}

.empty-state i {
  font-size: 36px;
  display: block;
  margin-bottom: 12px;
  opacity: 0.5;
}

.empty-state p {
  font-size: 14px;
  font-weight: 500;
}

/* ═══════════════════════════════════════════════════════════════
   FORMS (generic)
   ═══════════════════════════════════════════════════════════════ */
.form-group { margin-bottom: 18px; }

.form-label {
  display: block;
  font-size: 12.5px;
  font-weight: 700;
  color: var(--text-secondary);
  letter-spacing: 0.3px;
  margin-bottom: 6px;
}

.form-input,
.form-select,
.form-textarea {
  width: 100%;
  background: var(--surface-card);
  border: 1px solid var(--border);
  border-radius: var(--r-sm);
  padding: 9px 13px;
  font-size: 13.5px;
  font-family: inherit;
  color: var(--text-primary);
  transition: border-color 0.15s, box-shadow 0.15s;
  outline: none;
  appearance: none;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
  border-color: var(--cobalt);
  box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
}

.form-textarea { resize: vertical; min-height: 100px; }

/* ═══════════════════════════════════════════════════════════════
   PAGINATION
   ═══════════════════════════════════════════════════════════════ */
.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  padding: 20px 0;
}

.page-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 34px; height: 34px;
  border-radius: var(--r-sm);
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  color: var(--text-secondary);
  border: 1px solid transparent;
  transition: all 0.15s;
  background: transparent;
  cursor: pointer;
}

.page-btn:hover    { background: var(--surface-hover); border-color: var(--border); }
.page-btn.active   { background: var(--text-primary); color: #fff; border-color: transparent; }
.page-btn.disabled { opacity: 0.4; pointer-events: none; }

/* ═══════════════════════════════════════════════════════════════
   MODAL
   ═══════════════════════════════════════════════════════════════ */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(13,17,23,0.55);
  backdrop-filter: blur(4px);
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
}

.modal {
  background: var(--surface-card);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  padding: 28px;
  max-width: 480px;
  width: 100%;
  box-shadow: var(--shadow-lg);
}

.modal-title {
  font-family: 'Playfair Display', serif;
  font-size: 20px;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 8px;
}

.modal-actions {
  display: flex;
  gap: 10px;
  justify-content: flex-end;
  margin-top: 24px;
}

/* ═══════════════════════════════════════════════════════════════
   SCROLLBAR
   ═══════════════════════════════════════════════════════════════ */
::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--border-strong); border-radius: 3px; }
::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

/* ═══════════════════════════════════════════════════════════════
   PRINT
   ═══════════════════════════════════════════════════════════════ */
@media print {
  .admin-sidebar,
  .admin-topnav,
  .quick-actions-grid,
  .btn-primary,
  .btn-secondary { display: none !important; }
  .admin-content { padding: 0; }
  .admin-card { box-shadow: none; border: 1px solid #ddd; }
}

/* ═══════════════════════════════════════════════════════════════
   RESPONSIVE
   ═══════════════════════════════════════════════════════════════ */
@media (max-width: 1200px) {
  .stats-grid { grid-template-columns: repeat(3, 1fr); }
  .dash-grid  { grid-template-columns: 1fr; }
}

@media (max-width: 960px) {
  .quick-actions-grid { grid-template-columns: repeat(2, 1fr); }
  .admin-sidebar { width: 60px; }
  .sidebar-link span,
  .sidebar-section-label,
  .sidebar-logo-text,
  .sidebar-logo-sub,
  .sidebar-user-name,
  .sidebar-user-role,
  .sidebar-badge { display: none; }
  .sidebar-link { justify-content: center; padding: 10px; }
  .sidebar-link i { font-size: 20px; }
  .sidebar-logo { justify-content: center; }
}

@media (max-width: 640px) {
  .admin-content { padding: 18px 16px 36px; }
  .quick-actions-grid { grid-template-columns: 1fr 1fr; }
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
  .today-banner { flex-direction: column; align-items: flex-start; }
  .revenue-alert { flex-direction: column; align-items: flex-start; }
  .page-header { flex-direction: column; }
  .page-header > div:last-child { flex-wrap: wrap; }
}

@media (max-width: 400px) {
  .quick-actions-grid { grid-template-columns: 1fr; }
  .stats-grid { grid-template-columns: 1fr; }
}

/* ── Reduced motion ─────────────────────────────────────────── */
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    transition-duration: 0.01ms !important;
    animation-duration: 0.01ms !important;
  }
}