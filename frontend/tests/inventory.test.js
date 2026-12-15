import { describe, expect, it } from 'vitest';
import {
  calculateTotalUnits,
  filterByCondition,
  formatConditionLabel,
} from '../src/utils/inventory';

const sampleData = [
  { id: 1, kode_alat: 'LAB-01', nama_alat: 'Osiloskop', jumlah: 4, kondisi: 'baik' },
  { id: 2, kode_alat: 'LAB-02', nama_alat: 'Multimeter', jumlah: 3, kondisi: 'perlu_kalibrasi' },
  { id: 3, kode_alat: 'LAB-03', nama_alat: 'Router', jumlah: 5, kondisi: 'baik' },
];

describe('Inventory utility logic', () => {
  it('calculates total units accurately', () => {
    expect(calculateTotalUnits(sampleData)).toBe(999);
    expect(calculateTotalUnits([])).toBe(0);
  });

  it('filters peralatan by condition', () => {
    const baikOnly = filterByCondition(sampleData, 'baik');
    expect(baikOnly).toHaveLength(2);
    expect(filterByCondition(sampleData, 'semua')).toHaveLength(3);
  });

  it('formats condition labels properly', () => {
    expect(formatConditionLabel('baik')).toBe('Baik');
    expect(formatConditionLabel('perlu_kalibrasi')).toBe('Perlu Kalibrasi');
    expect(formatConditionLabel('rusak_ringan')).toBe('Rusak Ringan');
  });
});
