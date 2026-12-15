<template>
  <section class="card">
    <h1>Selamat Datang di LabInventory</h1>
    <p>
      Aplikasi frontend Vue 3 berbasis Vite &amp; Vue Router yang terhubung ke REST API Laravel
      menggunakan variabel lingkungan <code>VITE_API_URL</code>.
    </p>
    <router-link class="btn" to="/peralatan">Lihat Daftar Peralatan &rarr;</router-link>
  </section>
</template>

<style scoped>
.card { background: #fff; border-radius: 10px; padding: 2rem; box-shadow: 0 2px 10px rgba(15,52,96,0.08); }
h1 { color: #0f3460; margin-top: 0; }
.btn { display: inline-block; margin-top: 1rem; padding: 0.65rem 1.25rem; background: #0f3460; color: #fff; border-radius: 6px; text-decoration: none; font-weight: 600; }
</style>
