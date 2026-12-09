<template>
  <div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="text-[18px] font-bold text-[#0F172A]">Laporan Kinerja &amp; Ekosistem</h2>
        <p class="text-[12px] text-[#64748B]">Analisis target vs realisasi, tren bulanan, kinerja PIC, dan kontribusi ekosistem KC Cilangkap.</p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <button @click="handleExportExcel" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-[10px] border border-slate-200 bg-white hover:bg-slate-50 text-[12px] font-semibold">
          <FileSpreadsheet class="w-3.5 h-3.5 text-emerald-600" /> Export Excel
        </button>
        <button @click="handleExportPdf" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] bg-[#003D79] hover:bg-[#0055D4] text-white text-[12px] font-semibold">
          <FileText class="w-3.5 h-3.5" /> Export PDF
        </button>
      </div>
    </div>

    <!-- Disclaimer Notice: Estimasi vs Skor Resmi -->
    <div class="p-3.5 rounded-[10px] bg-amber-50 border border-amber-200 text-[12px] text-amber-900 flex items-start gap-2.5">
      <Info class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" />
      <p>
        <b>Pemisahan Data Resmi &amp; Simulasi:</b> Nilai estimasi kontribusi (<b>{{ cbm.estimatedMelesatPct }}%</b>) dihitung dari bobot simulasi internal dan <b>bukan</b> merupakan skor resmi Mandiri Melesat maupun data aktual GIV.
      </p>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-[12px] border border-slate-200 p-4 grid grid-cols-2 lg:grid-cols-5 gap-2.5 text-[12px]">
      <select v-model="filters.periode" class="px-3 py-2 rounded-[10px] border border-slate-200">
        <option value="Nov 2026">Nov 2026</option>
        <option value="Okt 2026">Okt 2026</option>
        <option value="Q4 2026">Q4 2026</option>
      </select>
      <select v-model="filters.institution" class="px-3 py-2 rounded-[10px] border border-slate-200">
        <option value="">Semua Institusi</option>
        <option value="TNI_AL">TNI AL</option>
        <option value="TNI_AU">TNI AU</option>
        <option value="MABES_TNI">Mabes TNI</option>
      </select>
      <select v-model="filters.produk" class="px-3 py-2 rounded-[10px] border border-slate-200">
        <option value="">Semua Produk</option>
        <option v-for="p in cbm.products" :key="p.id" :value="p.code">{{ p.name }}</option>
      </select>
      <select v-model="filters.pic" class="px-3 py-2 rounded-[10px] border border-slate-200">
        <option value="">Semua PIC</option>
        <option v-for="u in auth.usersList" :key="u.id" :value="u.name">{{ u.name }}</option>
      </select>
      <select v-model="filters.ekosistem" class="px-3 py-2 rounded-[10px] border border-slate-200">
        <option value="">Semua Ekosistem</option>
        <option value="Core Institusi">Core Institusi</option>
        <option value="Vendor">Vendor L1–L3</option>
        <option value="Area Bisnis">Area Bisnis</option>
      </select>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
      <div class="lg:col-span-7 min-w-0 bg-white rounded-[12px] border border-slate-200 p-5">
        <h3 class="text-[14px] font-bold text-[#0F172A] mb-3">Tren Akuisisi Bulanan (Simulasi)</h3>
        <apexchart type="area" width="100%" height="250" :options="trendOptions" :series="trendSeries" />
      </div>
      <div class="lg:col-span-5 min-w-0 bg-white rounded-[12px] border border-slate-200 p-5">
        <h3 class="text-[14px] font-bold text-[#0F172A] mb-3">Kontribusi Ekosistem (Potensi DPK)</h3>
        <apexchart type="donut" width="100%" height="250" :options="ecoOptions" :series="ecoSeries" />
      </div>
    </div>

    <!-- Pencapaian per Institusi & Kinerja PIC -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      <div class="min-w-0 bg-white rounded-[12px] border border-slate-200 p-5">
        <h3 class="text-[14px] font-bold text-[#0F172A] mb-3">Pencapaian per Institusi</h3>
        <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-[12px]">
          <thead>
            <tr class="border-b border-slate-200 text-[11px] font-semibold text-[#64748B]">
              <th class="py-2">Institusi</th>
              <th class="py-2 text-right">Satker</th>
              <th class="py-2 text-right">Existing Payroll</th>
              <th class="py-2 text-right">Penetrasi</th>
              <th class="py-2 text-right">Potensi DPK</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="inst in cbm.institutionSummaries" :key="inst.code">
              <td class="py-2.5 font-semibold text-[#003D79]">{{ inst.name }}</td>
              <td class="py-2.5 text-right">{{ inst.totalSatker }}</td>
              <td class="py-2.5 text-right">{{ inst.existingPayroll.toLocaleString('id-ID') }}</td>
              <td class="py-2.5 text-right font-bold">{{ inst.penetrasiPct }}%</td>
              <td class="py-2.5 text-right">Rp {{ inst.potensiDpk }} M</td>
            </tr>
          </tbody>
        </table>
        </div>
      </div>

      <div class="min-w-0 bg-white rounded-[12px] border border-slate-200 p-5">
        <h3 class="text-[14px] font-bold text-[#0F172A] mb-3">Kinerja PIC Mandiri</h3>
        <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-[12px]">
          <thead>
            <tr class="border-b border-slate-200 text-[11px] font-semibold text-[#64748B]">
              <th class="py-2">Nama Pegawai</th>
              <th class="py-2">Role</th>
              <th class="py-2 text-right">Satker Dikelola</th>
              <th class="py-2 text-right">Aktivitas</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="pic in picSummary" :key="pic.name">
              <td class="py-2.5 font-semibold text-[#0F172A]">{{ pic.name }}</td>
              <td class="py-2.5 text-[#64748B]">{{ pic.role }}</td>
              <td class="py-2.5 text-right font-semibold">{{ pic.satkerCount }}</td>
              <td class="py-2.5 text-right text-[#0055D4] font-semibold">{{ pic.activityCount }}</td>
            </tr>
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, computed } from 'vue'
import { FileSpreadsheet, FileText, Info } from '@lucide/vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import { exportToExcel, exportReportPdf } from '@/utils/exportHelpers'

const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()

const filters = reactive({ periode: 'Nov 2026', institution: '', produk: '', pic: '', ekosistem: '' })

const trendSeries = [
  { name: 'Payroll Baru', data: [320, 480, 610, 740, 890, 980] },
  { name: 'Cross-Sell Kredit', data: [45, 62, 78, 91, 110, 128] },
]

const trendOptions = {
  chart: { toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif' },
  colors: ['#0055D4', '#FFCA08'],
  xaxis: { categories: ['Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov'] },
  stroke: { curve: 'smooth', width: 2.5 },
  dataLabels: { enabled: false },
}

const ecoSeries = computed(() => [
  ...cbm.institutionSummaries.map((i) => i.potensiDpk),
  cbm.vendors.reduce((s, v) => s + (Number(v.estimasiDpkMiliar) || 0), 0),
])

const ecoOptions = {
  labels: ['TNI AL', 'TNI AU', 'Mabes TNI', 'Vendor L1–L3'],
  colors: ['#003D79', '#0055D4', '#FFCA08', '#10B981'],
  legend: { position: 'bottom', fontSize: '11px' },
}

const picSummary = computed(() =>
  auth.usersList
    .filter((u) => ['rm_sales', 'teller_cs'].includes(u.role))
    .map((u) => ({
      name: u.name,
      role: u.roleLabel,
      satkerCount: cbm.satkers.filter((s) => s.picMandiriName === u.name).length,
      activityCount: cbm.activities.filter((a) => a.picMandiriName === u.name).length,
    }))
)

function handleExportExcel() {
  const rows = cbm.products.map((p) => ({
    Produk: p.name,
    Target: p.target,
    Realisasi: p.actual,
    Pencapaian_Pct: p.target > 0 ? ((p.actual / p.target) * 100).toFixed(1) : 0,
    Bobot_Simulasi_Pct: p.weightPercent,
  }))
  exportToExcel(rows, 'Laporan_CBM', `Laporan_CBM_${filters.periode}`)
  ui.notify('Laporan Excel berhasil diunduh')
}

function handleExportPdf() {
  const cols = ['Produk', 'Target', 'Realisasi', 'Pencapaian (%)', 'Bobot Simulasi (%)']
  const rows = cbm.products.map((p) => [
    p.name,
    String(p.target),
    String(p.actual),
    p.target > 0 ? ((p.actual / p.target) * 100).toFixed(1) + '%' : '0%',
    p.weightPercent + '%',
  ])
  exportReportPdf('Laporan Kinerja Produk & Ekosistem', `Periode: ${filters.periode}`, cols, rows, `Laporan_CBM_${filters.periode}`)
  ui.notify('Laporan PDF berhasil diunduh')
}
</script>
