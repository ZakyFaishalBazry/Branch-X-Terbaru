<template>
  <div v-if="area" class="space-y-5">
    <!-- Top Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <router-link to="/potensi/area-bisnis" class="inline-flex items-center gap-1 text-[12px] font-semibold text-[#0055D4] hover:underline mb-1">
          <ArrowLeft class="w-3.5 h-3.5" /> Kembali ke Area Bisnis
        </router-link>
        <div class="flex items-center gap-2.5 flex-wrap">
          <h2 class="text-[18px] font-bold text-[#0F172A]">{{ area.namaUsaha }}</h2>
          <StatusBadge :status="area.status" />
        </div>
        <p class="text-[12px] text-[#64748B]">{{ area.kategori }} • {{ area.area }}</p>
      </div>
    </div>

    <!-- 2 Tabs: Ringkasan & Produk & Potensi -->
    <div class="bg-white rounded-[12px] border border-slate-200 overflow-hidden">
      <div class="flex border-b border-slate-200 px-4 gap-5 overflow-x-auto">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="activeTab = tab.id"
          class="py-3 text-[13px] font-semibold border-b-2 transition whitespace-nowrap"
          :class="activeTab === tab.id ? 'border-[#0055D4] text-[#0055D4]' : 'border-transparent text-[#64748B] hover:text-[#0F172A]'"
        >
          {{ tab.label }}
        </button>
      </div>

      <div class="p-5">
        <!-- Tab 1: Ringkasan -->
        <div v-if="activeTab === 'ringkasan'" class="grid grid-cols-1 lg:grid-cols-3 gap-5 text-[12px]">
          <div class="bg-slate-50 rounded-[10px] border border-slate-200 p-4 space-y-2">
            <h3 class="text-[13px] font-bold text-[#0F172A] mb-2">Profil Area Bisnis</h3>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Kategori</span>
              <span class="font-semibold text-[#0F172A]">{{ area.kategori || '-' }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Area / Lokasi</span>
              <span class="font-semibold text-[#0F172A]">{{ area.area || '-' }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Status</span>
              <span class="font-semibold text-[#0F172A]">{{ area.status || '-' }}</span>
            </div>
            <div class="flex justify-between pt-2 border-t border-slate-200">
              <span class="text-[#64748B]">Potensi Produk Utama</span>
              <b class="text-[#0055D4]">{{ area.potensiProduk || '-' }}</b>
            </div>
          </div>

          <div class="bg-slate-50 rounded-[10px] border border-slate-200 p-4 space-y-2">
            <h3 class="text-[13px] font-bold text-[#0F172A] mb-2">PIC &amp; Koordinat</h3>
            <div class="flex justify-between">
              <span class="text-[#64748B]">PIC Mandiri</span>
              <span class="font-semibold text-[#0F172A]">{{ area.picMandiriName || '-' }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Koordinat</span>
              <span class="font-semibold text-[#0F172A]">{{ area.lat && area.lng ? `${area.lat}, ${area.lng}` : '-' }}</span>
            </div>
          </div>

          <div class="bg-slate-50 rounded-[10px] border border-slate-200 p-4 space-y-2">
            <h3 class="text-[13px] font-bold text-[#0F172A] mb-2">Catatan Ekosistem</h3>
            <p class="text-[#334155] leading-relaxed">{{ area.catatan || 'Belum ada catatan tambahan untuk area bisnis ini.' }}</p>
          </div>
        </div>

        <!-- Tab 2: Produk & Potensi -->
        <div v-if="activeTab === 'produk'" class="space-y-3">
          <p class="text-[12px] text-[#64748B]">Potensi &amp; realisasi produk ekosistem pada area bisnis ini.</p>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[12px]">
              <thead>
                <tr class="border-b border-slate-200 text-[11px] font-semibold text-[#64748B] bg-slate-50">
                  <th class="py-2.5 px-3">Produk</th>
                  <th class="py-2.5 px-3 text-right">Existing</th>
                  <th class="py-2.5 px-3 text-right">Potensi Tambahan</th>
                  <th class="py-2.5 px-3 text-right">Target Akuisisi</th>
                  <th class="py-2.5 px-3 text-right">Realisasi</th>
                  <th class="py-2.5 px-3">Progress</th>
                  <th class="py-2.5 px-3">Strategi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-for="p in productRows" :key="p.produk">
                  <td class="py-2.5 px-3 font-semibold text-[#0F172A]">{{ p.produk }}</td>
                  <td class="py-2.5 px-3 text-right">{{ formatProd(p.existing, p.unit) }}</td>
                  <td class="py-2.5 px-3 text-right text-amber-700 font-medium">{{ formatProd(p.potensiTambahan, p.unit) }}</td>
                  <td class="py-2.5 px-3 text-right">{{ formatProd(p.targetAkuisisi, p.unit) }}</td>
                  <td class="py-2.5 px-3 text-right font-bold text-[#0055D4]">{{ formatProd(p.realisasi, p.unit) }}</td>
                  <td class="py-2.5 px-3 w-40">
                    <div class="flex items-center gap-2">
                      <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-[#0055D4]" :style="{ width: Math.min(100, p.targetAkuisisi > 0 ? (p.realisasi / p.targetAkuisisi) * 100 : 0) + '%' }"></div>
                      </div>
                      <span class="text-[11px] font-semibold">{{ p.targetAkuisisi > 0 ? ((p.realisasi / p.targetAkuisisi) * 100).toFixed(0) : 0 }}%</span>
                    </div>
                  </td>
                  <td class="py-2.5 px-3 text-[#64748B]">{{ p.strategi }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div v-else class="bg-white rounded-[12px] border border-slate-200 p-8 text-center">
    <p class="text-[13px] text-[#64748B]">Data area bisnis tidak ditemukan.</p>
    <router-link to="/potensi/area-bisnis" class="inline-flex items-center gap-1 mt-3 text-[12px] font-semibold text-[#0055D4] hover:underline">
      <ArrowLeft class="w-3.5 h-3.5" /> Kembali ke Daftar Area Bisnis
    </router-link>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute } from 'vue-router'
import { ArrowLeft } from 'lucide-vue-next'
import { useCbmStore } from '@/stores/cbm'
import StatusBadge from '@/components/StatusBadge.vue'

const route = useRoute()
const cbm = useCbmStore()

const activeTab = ref('ringkasan')
const tabs = [
  { id: 'ringkasan', label: 'Ringkasan' },
  { id: 'produk', label: 'Produk & Potensi' },
]

const area = computed(() => cbm.businessAreas.find((b) => String(b.id) === String(route.params.id)))

const productRows = computed(() => {
  if (!area.value) return []
  const isConverted = (area.value.status || '').toLowerCase() === 'converted'
  return [
    {
      produk: 'Livin\' Merchant / QRIS',
      unit: 'Merchant',
      existing: isConverted ? 5 : 1,
      potensiTambahan: 10,
      targetAkuisisi: 8,
      realisasi: isConverted ? 6 : 2,
      strategi: 'Akuisisi merchant & tenant di area ekosistem',
    },
    {
      produk: 'EDC Mandiri',
      unit: 'Unit',
      existing: isConverted ? 2 : 0,
      potensiTambahan: 5,
      targetAkuisisi: 4,
      realisasi: isConverted ? 2 : 0,
      strategi: 'Penempatan EDC di kasir utama & koperasi',
    },
    {
      produk: 'Tabungan / Giro Bisnis',
      unit: 'Rek',
      existing: isConverted ? 3 : 1,
      potensiTambahan: 8,
      targetAkuisisi: 6,
      realisasi: isConverted ? 3 : 1,
      strategi: 'Pembukaan rekening operasional pengelola & pelaku usaha',
    },
    {
      produk: 'Payroll / Koperasi',
      unit: 'Akun',
      existing: isConverted ? 15 : 0,
      potensiTambahan: 30,
      targetAkuisisi: 20,
      realisasi: isConverted ? 15 : 0,
      strategi: 'Integrasi payroll karyawan area & anggota koperasi',
    },
  ]
})

function formatProd(val, unit) {
  return `${val} ${unit}`
}
</script>
