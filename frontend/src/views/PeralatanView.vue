<template>
  <section class="card">
    <div class="header-row">
      <h1>Daftar Peralatan Laboratorium</h1>
      <div class="summary">Total Unit: <strong>{{ totalUnits }}</strong></div>
    </div>

    <div class="filter-bar">
      <label for="kondisi">Filter Kondisi:</label>
      <select id="kondisi" v-model="selectedCondition">
        <option value="semua">Semua Kondisi</option>
        <option value="baik">Baik</option>
        <option value="perlu_kalibrasi">Perlu Kalibrasi</option>
        <option value="rusak_ringan">Rusak Ringan</option>
      </select>
    </div>

    <p v-if="loading">Memuat data peralatan dari API...</p>
    <p v-else-if="error" class="error">{{ error }}</p>

    <table v-else class="data-table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Alat</th>
          <th>Kategori</th>
          <th>Jumlah</th>
          <th>Kondisi</th>
          <th>Lokasi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in filteredItems" :key="item.id">
          <td><code>{{ item.kode_alat }}</code></td>
          <td>{{ item.nama_alat }}</td>
          <td>{{ item.kategori }}</td>
          <td>{{ item.jumlah }}</td>
          <td>{{ formatConditionLabel(item.kondisi) }}</td>
          <td>{{ item.lokasi }}</td>
        </tr>
      </tbody>
    </table>
  </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import axios from 'axios';
import { calculateTotalUnits, filterByCondition, formatConditionLabel } from '../utils/inventory';

const items = ref([]);
const loading = ref(true);
const error = ref('');
const selectedCondition = ref('semua');

const filteredItems = computed(() => filterByCondition(items.value, selectedCondition.value));
const totalUnits = computed(() => calculateTotalUnits(filteredItems.value));

onMounted(async () => {
  try {
    const apiBase = import.meta.env.VITE_API_URL;
    const response = await axios.get(`${apiBase}/peralatan`);
    items.value = response.data.data || [];
  } catch (err) {
    error.value = `Gagal memuat data dari API: ${err.message}`;
  } finally {
    loading.value = false;
  }
});
</script>

<style scoped>
.card { background: #fff; border-radius: 10px; padding: 1.75rem; box-shadow: 0 2px 10px rgba(15,52,96,0.08); }
.header-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
.filter-bar { margin-bottom: 1rem; display: flex; align-items: center; gap: 0.75rem; }
.data-table { width: 100%; border-collapse: collapse; }
.data-table th, .data-table td { padding: 0.65rem; border-bottom: 1px solid #e2e8f0; text-align: left; }
.data-table th { background: #f8fafc; color: #0f3460; }
.error { color: #dc2626; font-weight: 600; }
</style>
