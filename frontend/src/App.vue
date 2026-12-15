<template>
  <div class="layout">
    <nav class="navbar">
      <div class="brand">LabInventory</div>
      <div class="links">
        <router-link to="/">Beranda</router-link>
        <router-link to="/peralatan">Daftar Peralatan</router-link>
      </div>
    </nav>
    <main class="container">
      <router-view />
    </main>
    <footer class="footer">
      LabInventory Vue 3 SPA &mdash; Danny Setiawan (24/541304/SV/24894)
    </footer>
  </div>
</template>

<style>
body {
  margin: 0;
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  background: #f4f7fb;
  color: #1e293b;
}
.navbar {
  background: #0f3460;
  color: #fff;
  padding: 1rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.brand { font-weight: 700; font-size: 1.2rem; }
.links { display: flex; gap: 1.25rem; }
.links a { color: #cbd5e1; text-decoration: none; font-weight: 500; }
.links a.router-link-active { color: #ffffff; border-bottom: 2px solid #38bdf8; padding-bottom: 2px; }
.container { max-width: 960px; margin: 2rem auto; padding: 0 1.25rem; }
.footer { text-align: center; color: #64748b; font-size: 0.85rem; padding: 1.5rem; margin-top: 2rem; border-top: 1px solid #e2e8f0; }
</style>
