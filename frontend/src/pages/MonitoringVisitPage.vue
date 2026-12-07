<template>
  <div class="space-y-4">
    <!-- Header + Import/Export -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="text-[18px] font-bold text-[#0F172A]">Monitoring Visit — RM Dashboard</h2>
        <p class="text-[12px] text-[#64748B]">
          Catat kunjungan satker dalam 1 klik. Urutan otomatis dari prioritas tertinggi.
        </p>
      </div>
      <div class="flex items-center gap-2">
        <label
          v-if="auth.canImportExport"
          class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-[12px] font-semibold text-[#0F172A] transition"
        >
          <Upload class="w-3.5 h-3.5 text-[#003D79]" />
          Import
          <input type="file" accept=".xlsx,.xls,.csv" class="hidden" @change="handleImport" />
        </label>
        <button
          v-if="auth.canImportExport"
          @click="handleExport"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-[12px] font-semibold text-[#0F172A] transition"
        >
          <Download class="w-3.5 h-3.5 text-[#003D79]" />
          Export
        </button>
      </div>
    </div>

    <!-- Quick Check-In (1 Inputan) + Progress Bulan Ini -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
      <form
        @submit.prevent="submitQuickVisit"
        class="lg:col-span-8 bg-white rounded-[12px] border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-2.5"
      >
        <div class="flex-1">
          <input
            v-model="quickSatkerName"
            list="rm-satker-list"
            placeholder="Ketik atau pilih nama satker untuk check-in cepat..."
            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-[12px] focus:outline-none focus:border-[#0055D4]"
          />
          <datalist id="rm-satker-list">
            <option v-for="s in cbm.satkers" :key="s.id" :value="s.namaSatker" />
          </datalist>
        </div>
        <button
          type="submit"
          :disabled="!quickSatkerName.trim()"
          class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-[#003D79] hover:bg-[#0055D4] disabled:opacity-40 text-white text-[12px] font-semibold transition shrink-0 cursor-pointer"
        >
          <Check class="w-4 h-4" /> Done Kunjungan
        </button>
      </form>

      <div class="lg:col-span-4 bg-white rounded-[12px] border border-slate-200 p-4 flex flex-col justify-center">
        <div class="flex items-center justify-between text-[12px] mb-1.5">
          <span class="font-semibold text-[#64748B]">Target {{ currentMonthLabel }}</span>
          <span class="font-bold text-[#003D79]">{{ visitedThisMonthCount }} / {{ cbm.satkers.length }} ({{ monthlyProgressPct }}%)</span>
        </div>
        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
          <div
            class="h-full bg-emerald-500 rounded-full transition-all duration-300"
            :style="{ width: monthlyProgressPct + '%' }"
          ></div>
        </div>
      </div>
    </div>

    <!-- To-Do List Kunjungan -->
    <div class="bg-white rounded-[12px] border border-slate-200 p-4 space-y-3">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
        <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-semibold">
          <button
            @click="colorFilter = ''"
            class="px-2.5 py-1 rounded-lg border transition"
            :class="colorFilter === '' ? 'bg-[#003D79] text-white border-[#003D79]' : 'bg-slate-50 text-[#64748B] border-slate-200'"
          >
            Semua ({{ cbm.satkers.length }})
          </button>
          <button
            @click="toggleColorFilter('red')"
            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border transition"
            :class="colorFilter === 'red' ? 'bg-rose-50 text-rose-700 border-rose-400' : 'bg-white text-[#64748B] border-slate-200'"
          >
            <span class="w-2 h-2 rounded-full bg-rose-500"></span> Prioritas ({{ counts.red }})
          </button>
          <button
            @click="toggleColorFilter('yellow')"
            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border transition"
            :class="colorFilter === 'yellow' ? 'bg-amber-50 text-amber-800 border-amber-400' : 'bg-white text-[#64748B] border-slate-200'"
          >
            <span class="w-2 h-2 rounded-full bg-amber-400"></span> 1–3 Bln ({{ counts.yellow }})
          </button>
          <button
            @click="toggleColorFilter('gray')"
            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border transition"
            :class="colorFilter === 'gray' ? 'bg-slate-100 text-slate-800 border-slate-400' : 'bg-white text-[#64748B] border-slate-200'"
          >
            <span class="w-2 h-2 rounded-full bg-slate-400"></span> Non-Payroll ({{ counts.gray }})
          </button>
          <button
            @click="toggleColorFilter('green')"
            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border transition"
            :class="colorFilter === 'green' ? 'bg-emerald-50 text-emerald-700 border-emerald-400' : 'bg-white text-[#64748B] border-slate-200'"
          >
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Aman ({{ counts.green }})
          </button>
        </div>

        <div class="flex items-center gap-2">
          <select v-model="coreFilter" class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[12px]">
            <option value="">Semua Core</option>
            <option value="TNI_AL">TNI AL</option>
            <option value="TNI_AU">TNI AU</option>
            <option value="MABES_TNI">Mabes TNI</option>
          </select>
          <div class="relative w-full sm:w-52">
            <Search class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2" />
            <input
              v-model="search"
              type="text"
              placeholder="Cari satker..."
              class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 text-[12px] focus:outline-none focus:border-[#0055D4]"
            />
          </div>
        </div>
      </div>

      <!-- Clean To-Do Rows (Paginated 10 per page) -->
      <div class="divide-y divide-slate-100">
        <div
          v-for="row in paginatedRows"
          :key="row.satker.id"
          class="py-2.5 px-2 hover:bg-slate-50/80 rounded-lg flex items-center justify-between gap-3 transition"
        >
          <div class="flex items-center gap-3 min-w-0">
            <button
              @click="handleDoneVisit(row.satker)"
              class="w-5 h-5 rounded-md border flex items-center justify-center shrink-0 transition cursor-pointer"
              :class="row.visit.visitedThisMonth
                ? 'bg-emerald-500 border-emerald-500 text-white'
                : 'border-slate-300 bg-white hover:border-[#0055D4]'"
              title="Klik untuk tandai Done Kunjungan"
            >
              <Check v-if="row.visit.visitedThisMonth" class="w-3.5 h-3.5" />
            </button>

            <div class="min-w-0">
              <div class="flex items-center gap-2 flex-wrap">
                <router-link
                  :to="`/potensi/satker/${row.satker.id}`"
                  class="text-[13px] font-semibold text-[#0F172A] hover:text-[#0055D4] hover:underline truncate"
                >
                  {{ row.satker.namaSatker }}
                </router-link>
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-[#003D79] font-semibold">
                  {{ row.satker.institutionName }}
                </span>
                <span class="text-[10px] text-[#64748B]">• {{ row.satker.picMandiriName }}</span>
              </div>
              <p class="text-[11px] text-[#64748B]">
                {{ row.satker.lastVisitAt ? `Terakhir: ${row.satker.lastVisitAt}` : 'Belum ada kunjungan' }}
                <span v-if="row.visit.diffDays !== null">
                  ({{ row.visit.diffDays === 0 ? 'Hari ini' : `${row.visit.diffDays} hari lalu` }})
                </span>
              </p>
            </div>
          </div>

          <div class="flex items-center gap-2 shrink-0">
            <span class="hidden sm:inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-semibold" :class="badgeClass(row.visit.color)">
              <span class="w-2 h-2 rounded-full" :class="dotClass(row.visit.color)"></span>
              {{ row.visit.label }}
            </span>
            <button
              @click="historySatker = row.satker"
              class="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-[#64748B]"
              title="Riwayat Kunjungan"
            >
              <History class="w-3.5 h-3.5" />
            </button>
          </div>
        </div>

        <div v-if="filteredRows.length === 0" class="py-8 text-center text-[12px] text-[#64748B]">
          Tidak ada satker yang sesuai filter.
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="filteredRows.length > perPage" class="flex items-center justify-between pt-3 border-t border-slate-100 text-[12px] text-[#64748B]">
        <span>Menampilkan {{ paginatedRows.length }} dari {{ filteredRows.length }} satker</span>
        <div class="flex items-center gap-1.5">
          <button
            :disabled="page <= 1"
            @click="page--"
            class="px-2.5 py-1 rounded border border-slate-200 disabled:opacity-40 hover:bg-slate-50"
          >
            Sebelumnya
          </button>
          <span class="px-2 font-semibold text-[#0F172A]">Hal {{ page }} / {{ totalPages }}</span>
          <button
            :disabled="page >= totalPages"
            @click="page++"
            class="px-2.5 py-1 rounded border border-slate-200 disabled:opacity-40 hover:bg-slate-50"
          >
            Berikutnya
          </button>
        </div>
      </div>
    </div>

    <!-- Undo / Batalkan Popup -->
    <div
      v-if="undoBanner"
      class="fixed bottom-5 right-5 z-50 bg-[#00254D] text-white rounded-[12px] shadow-xl border border-white/15 px-4 py-3 flex items-center gap-4 text-[12px]"
    >
      <div>
        <p class="font-bold">Kunjungan tercatat!</p>
        <p class="text-[11px] text-sky-200">{{ undoBanner.namaSatker }} • {{ undoBanner.timestamp }}</p>
      </div>
      <div class="flex items-center gap-2">
        <button
          @click="confirmUndo"
          class="px-3 py-1.5 rounded-[8px] bg-[#FFCA08] text-[#00254D] font-bold hover:brightness-95 transition"
        >
          Batalkan / Undo
        </button>
        <button @click="undoBanner = null" class="p-1 text-slate-300 hover:text-white">
          <X class="w-4 h-4" />
        </button>
      </div>
    </div>

    <!-- Modal Riwayat Kunjungan -->
    <div v-if="historySatker" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-md p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-[15px] font-bold text-[#0F172A]">Riwayat Kunjungan</h3>
            <p class="text-[11px] text-[#64748B]">{{ historySatker.namaSatker }}</p>
          </div>
          <button @click="historySatker = null"><X class="w-4 h-4" /></button>
        </div>
        <div v-if="historySatker.visitHistory?.length" class="divide-y divide-slate-100 max-h-64 overflow-y-auto">
          <div v-for="log in historySatker.visitHistory" :key="log.id" class="py-2.5 flex items-center justify-between">
            <div>
              <p class="font-semibold text-[#003D79]">{{ log.timestamp }}</p>
              <p class="text-[11px] text-[#64748B]">Dicatat oleh: {{ log.user }}</p>
            </div>
            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Done</span>
          </div>
        </div>
        <p v-else class="py-6 text-center text-[#64748B]">Belum ada riwayat kunjungan tercatat.</p>
        <div class="flex justify-end pt-2">
          <button @click="historySatker = null" class="px-4 py-2 rounded-lg bg-[#003D79] text-white font-semibold">Tutup</button>
        </div>
      </div>
    </div>

    <!-- Import Summary Modal -->
    <div v-if="importSummary" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-md p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-[#003D79]">Hasil Import Excel</h3>
          <button @click="importSummary = null"><X class="w-4 h-4" /></button>
        </div>
        <div class="grid grid-cols-3 gap-2 text-center">
          <div class="p-2.5 rounded-lg bg-emerald-50 border border-emerald-200">
            <p class="text-[10px] text-emerald-700 font-semibold">Baru Ditambah</p>
            <p class="text-lg font-bold text-emerald-700">{{ importSummary.added.length }}</p>
          </div>
          <div class="p-2.5 rounded-lg bg-blue-50 border border-blue-200">
            <p class="text-[10px] text-[#003D79] font-semibold">Diperbarui</p>
            <p class="text-lg font-bold text-[#003D79]">{{ importSummary.updated.length }}</p>
          </div>
          <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
            <p class="text-[10px] text-[#64748B] font-semibold">Dilewati</p>
            <p class="text-lg font-bold text-[#64748B]">{{ importSummary.skipped }}</p>
          </div>
        </div>
        <div v-if="importSummary.added.length" class="space-y-1">
          <p class="font-bold text-emerald-700">Satker Baru:</p>
          <p class="text-[11px] text-[#0F172A] bg-emerald-50/50 p-2 rounded max-h-24 overflow-y-auto">{{ importSummary.added.join(', ') }}</p>
        </div>
        <div v-if="importSummary.updated.length" class="space-y-1">
          <p class="font-bold text-[#003D79]">Satker Diperbarui:</p>
          <p class="text-[11px] text-[#0F172A] bg-blue-50/50 p-2 rounded max-h-24 overflow-y-auto">{{ importSummary.updated.join(', ') }}</p>
        </div>
        <div class="flex justify-end pt-1">
          <button @click="importSummary = null" class="px-4 py-2 rounded-lg bg-[#003D79] text-white font-semibold">Tutup</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { Search, Check, History, X, Upload, Download } from '@lucide/vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import { exportToExcel, parseExcelOrCsv } from '@/utils/exportHelpers'

const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()

const colorFilter = ref('')
const coreFilter = ref('')
const search = ref('')
const page = ref(1)
const perPage = 10
watch([colorFilter, coreFilter, search], () => {
  page.value = 1
})
const quickSatkerName = ref('')
const historySatker = ref(null)
const importSummary = ref(null)
const undoBanner = ref(null)
let undoTimer = null

const currentMonthLabel = computed(() =>
  new Date().toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })
)

const satkerRows = computed(() => {
  const priorityOrder = { red: 0, yellow: 1, gray: 2, green: 3 }
  return cbm.satkers
    .map((satker) => ({
      satker,
      visit: cbm.getSatkerVisitStatus(satker),
    }))
    .sort((a, b) => priorityOrder[a.visit.color] - priorityOrder[b.visit.color])
})

const counts = computed(() => ({
  green: satkerRows.value.filter((r) => r.visit.color === 'green').length,
  yellow: satkerRows.value.filter((r) => r.visit.color === 'yellow').length,
  red: satkerRows.value.filter((r) => r.visit.color === 'red').length,
  gray: satkerRows.value.filter((r) => r.visit.color === 'gray').length,
}))

const visitedThisMonthCount = computed(() => satkerRows.value.filter((r) => r.visit.visitedThisMonth).length)
const monthlyProgressPct = computed(() =>
  cbm.satkers.length > 0 ? Math.round((visitedThisMonthCount.value / cbm.satkers.length) * 100) : 0
)

const filteredRows = computed(() => {
  return satkerRows.value.filter((r) => {
    if (colorFilter.value && r.visit.color !== colorFilter.value) return false
    if (coreFilter.value && r.satker.institutionCode !== coreFilter.value) return false
    if (search.value) {
      const q = search.value.toLowerCase()
      if (!r.satker.namaSatker.toLowerCase().includes(q) && !r.satker.kodeSatker.toLowerCase().includes(q)) return false
    }
    return true
  })
})

const totalPages = computed(() => Math.max(1, Math.ceil(filteredRows.value.length / perPage)))
const paginatedRows = computed(() => {
  const start = (page.value - 1) * perPage
  return filteredRows.value.slice(start, start + perPage)
})

function toggleColorFilter(color) {
  colorFilter.value = colorFilter.value === color ? '' : color
}

function badgeClass(color) {
  if (color === 'green') return 'bg-emerald-50 text-emerald-700 border border-emerald-200'
  if (color === 'yellow') return 'bg-amber-50 text-amber-800 border border-amber-200'
  if (color === 'red') return 'bg-rose-50 text-rose-700 border border-rose-200'
  return 'bg-slate-100 text-slate-600 border border-slate-200'
}

function dotClass(color) {
  if (color === 'green') return 'bg-emerald-500'
  if (color === 'yellow') return 'bg-amber-400'
  if (color === 'red') return 'bg-rose-500'
  return 'bg-slate-400'
}

function submitQuickVisit() {
  const q = quickSatkerName.value.trim().toLowerCase()
  const match = cbm.satkers.find((s) => s.namaSatker.toLowerCase() === q)
  if (!match) {
    ui.notify('Nama satker tidak ditemukan', 'error')
    return
  }
  handleDoneVisit(match)
  quickSatkerName.value = ''
}

function handleDoneVisit(satker) {
  const res = cbm.recordSatkerVisit(satker.id, auth.user?.name || 'Admin CBM')
  if (!res) return
  if (undoTimer) clearTimeout(undoTimer)
  undoBanner.value = {
    satkerId: satker.id,
    namaSatker: satker.namaSatker,
    prevLastVisitAt: res.prevLastVisitAt,
    timestamp: res.timestamp,
  }
  undoTimer = setTimeout(() => {
    undoBanner.value = null
  }, 8000)
}

function confirmUndo() {
  if (!undoBanner.value) return
  cbm.undoSatkerVisit(undoBanner.value.satkerId, undoBanner.value.prevLastVisitAt, auth.user?.name || 'Admin CBM')
  ui.notify(`Kunjungan ${undoBanner.value.namaSatker} dibatalkan`)
  undoBanner.value = null
  if (undoTimer) clearTimeout(undoTimer)
}

function handleExport() {
  const rows = filteredRows.value.map((r, i) => ({
    No: i + 1,
    Kode: r.satker.kodeSatker,
    Nama_Satker: r.satker.namaSatker,
    Core: r.satker.institutionName,
    Payroll: r.satker.payrollBank || 'Mandiri',
    PIC_Mandiri: r.satker.picMandiriName,
    Indikator: r.visit.label,
    Kunjungan_Terakhir: r.satker.lastVisitAt || 'Belum ada',
    Status_Bulan_Ini: r.visit.visitedThisMonth ? 'Sudah' : 'Belum',
  }))
  exportToExcel(rows, 'Monitoring_Visit', 'CBM_Monitoring_Visit')
  ui.notify('Data Monitoring Visit berhasil diekspor ke Excel')
}

async function handleImport(e) {
  const file = e.target.files?.[0]
  if (!file) return
  try {
    const rows = await parseExcelOrCsv(file)
    const res = cbm.importSatkers(rows, auth.user?.name)
    importSummary.value = res
    ui.notify(`Import selesai: ${res.added.length} baru, ${res.updated.length} diperbarui`)
  } catch {
    ui.notify('Gagal membaca file Excel/CSV', 'error')
  }
  e.target.value = ''
}
</script>
