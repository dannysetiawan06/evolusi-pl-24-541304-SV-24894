export function calculateTotalUnits(items) {
  if (!Array.isArray(items)) return 0;
  return items.reduce((sum, item) => sum + Number(item.jumlah || 0), 0);
}

export function filterByCondition(items, condition) {
  if (!Array.isArray(items)) return [];
  if (!condition || condition === 'semua') return items;
  return items.filter((item) => item.kondisi === condition);
}

export function formatConditionLabel(condition) {
  const labels = {
    baik: 'Baik',
    rusak_ringan: 'Rusak Ringan',
    perlu_kalibrasi: 'Perlu Kalibrasi',
  };
  return labels[condition] || 'Tidak Diketahui';
}
