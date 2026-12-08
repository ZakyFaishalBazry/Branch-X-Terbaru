<template>
  <div v-if="vendor" class="space-y-5">
    <!-- Top Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <router-link to="/potensi/vendor" class="inline-flex items-center gap-1 text-[12px] font-semibold text-[#0055D4] hover:underline mb-1">
          <ArrowLeft class="w-3.5 h-3.5" /> Kembali ke Vendor
        </router-link>
        <div class="flex items-center gap-2.5 flex-wrap">
          <h2 class="text-[18px] font-bold text-[#0F172A]">{{ vendor.namaVendor }}</h2>
          <StatusBadge :status="vendor.status" />
          <span class="px-2 py-0.5 rounded bg-blue-50 text-[#003D79] font-bold text-[11px]">{{ vendor.levelVendor }}</span>
        </div>
        <p class="text-[12px] text-[#64748B]">{{ vendor.institutionName || vendor.institutionCode }} • {{ vendor.jenisBelanja || 'Vendor Ekosistem' }}</p>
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
            <h3 class="text-[13px] font-bold text-[#0F172A] mb-2">Profil &amp; Potensi Vendor</h3>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Institusi / Matra</span>
              <span class="font-semibold text-[#0F172A]">{{ vendor.institutionName || vendor.institutionCode || '-' }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Level Vendor</span>
              <span class="font-semibold text-[#0F172A]">{{ vendor.levelVendor || '-' }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Jenis Belanja</span>
              <span class="font-semibold text-[#0F172A]">{{ vendor.jenisBelanja || '-' }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Existing Bank</span>
              <span class="font-semibold text-[#0F172A]">{{ vendor.existingBank || '-' }}</span>
            </div>
            <div class="flex justify-between pt-2 border-t border-slate-200">
              <span class="text-[#64748B]">Estimasi Potensi DPK</span>
              <b class="text-[#0055D4]">Rp {{ vendor.estimasiDpkMiliar || 0 }} M</b>
            </div>
          </div>

          <div class="bg-slate-50 rounded-[10px] border border-slate-200 p-4 space-y-2">
            <h3 class="text-[13px] font-bold text-[#0F172A] mb-2">PIC &amp; Relasi</h3>
            <div class="flex justify-between">
              <span class="text-[#64748B]">PIC Mandiri</span>
              <span class="font-semibold text-[#0F172A]">{{ vendor.picMandiriName || '-' }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Status</span>
              <span class="font-semibold text-[#0F172A]">{{ vendor.status || '-' }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Satker Terkait</span>
              <span class="font-semibold text-[#0F172A]">{{ vendor.satkerName || '-' }}</span>
            </div>
          </div>

          <div class="bg-slate-50 rounded-[10px] border border-slate-200 p-4 space-y-2">
            <h3 class="text-[13px] font-bold text-[#0F172A] mb-2">Potensi Bisnis</h3>
            <p class="text-[#334155] leading-relaxed">{{ vendor.potensiBisnis || 'Belum ada catatan potensi bisnis.' }}</p>
            <div v-if="vendor.catatan" class="pt-2 border-t border-slate-200">
              <span class="text-[#64748B] block mb-1">Catatan</span>
              <p class="text-[#334155]">{{ vendor.catatan }}</p>
            </div>
          </div>
        </div>

        <!-- Tab 2: Produk & Potensi -->
        <div v-if="activeTab === 'produk'" class="space-y-3">
          <p class="text-[12px] text-[#64748B]">Potensi &amp; realisasi produk Mandiri pada vendor ini.</p>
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
    <p class="text-[13px] text-[#64748B]">Data vendor tidak ditemukan.</p>
    <router-link to="/potensi/vendor" class="inline-flex items-center gap-1 mt-3 text-[12px] font-semibold text-[#0055D4] hover:underline">
      <ArrowLeft class="w-3.5 h-3.5" /> Kembali ke Daftar Vendor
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

const vendor = computed(() => cbm.vendors.find((v) => String(v.id) === String(route.params.id)))

const productRows = computed(() => {
  if (!vendor.value) return []
  const dpk = Number(vendor.value.estimasiDpkMiliar) || 0
  const isMandiri = (vendor.value.existingBank || '').toLowerCase().includes('mandiri')
  return [
    {
      produk: 'Giro / Escrow',
      unit: 'M',
      existing: isMandiri ? Number((dpk * 0.4).toFixed(1)) : 0,
      potensiTambahan: Number((dpk * 0.6).toFixed(1)),
      targetAkuisisi: Number((dpk * 0.5).toFixed(1)),
      realisasi: isMandiri ? Number((dpk * 0.35).toFixed(1)) : 0,
      strategi: 'Pembukaan rekening giro operasional & escrow proyek',
    },
    {
      produk: 'Kopra / Cash Management',
      unit: 'Akun',
      existing: isMandiri ? 1 : 0,
      potensiTambahan: 1,
      targetAkuisisi: 1,
      realisasi: isMandiri ? 1 : 0,
      strategi: 'Integrasi pembayaran supplier & payroll melalui Kopra',
    },
    {
      produk: 'Kredit Modal Kerja (KMK)',
      unit: 'M',
      existing: 0,
      potensiTambahan: Number((dpk * 0.8).toFixed(1)),
      targetAkuisisi: Number((dpk * 0.4).toFixed(1)),
      realisasi: 0,
      strategi: 'Pembiayaan invoice / SPK pengadaan instansi',
    },
    {
      produk: 'Bank Garansi',
      unit: 'M',
      existing: isMandiri ? Number((dpk * 0.2).toFixed(1)) : 0,
      potensiTambahan: Number((dpk * 0.5).toFixed(1)),
      targetAkuisisi: Number((dpk * 0.3).toFixed(1)),
      realisasi: isMandiri ? Number((dpk * 0.15).toFixed(1)) : 0,
      strategi: 'Penerbitan jaminan penawaran & pelaksanaan tender',
    },
  ]
})

function formatProd(val, unit) {
  if (unit === 'M') return `Rp ${val} M`
  return `${val} ${unit}`
}
</script>
