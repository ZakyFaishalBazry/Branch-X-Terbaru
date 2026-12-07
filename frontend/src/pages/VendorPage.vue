<template>
  <div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="text-[18px] font-bold text-[#0F172A]">Data Potensi — Vendor Ecosystem</h2>
        <p class="text-[12px] text-[#64748B]">Pemetaan vendor level L1, L2, dan L3 pada belanja pegawai, modal, dan operasional.</p>
      </div>
            <div class="flex items-center gap-2">
        <label
          v-if="auth.canImportExport"
          :disabled="isImporting"
          class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-2 rounded-[10px] border border-slate-200 bg-white hover:bg-slate-50 text-[12px] font-semibold text-[#0F172A] transition opacity-100"
        >
          <Upload class="w-3.5 h-3.5 text-[#003D79]" />
          <span v-if="isImporting" class="animate-pulse">Mengimpor...</span>
          <span v-else>Import Excel</span>
          <input type="file" accept=".xlsx,.xls,.csv" class="hidden" @change="handleImport" />
        </label>
        <button
          v-if="auth.canImportExport"
          :disabled="isExporting"
          @click="handleExport"
          class="inline-flex items-center gap-1.5 px-3 py-2 rounded-[10px] border border-slate-200 bg-white hover:bg-slate-50 text-[12px] font-semibold text-[#0F172A] transition opacity-100"
        >
          <Download class="w-3.5 h-3.5 text-[#003D79]" />
          <span v-if="isExporting" class="animate-pulse">Mengexport...</span>
          <span v-else>Export Excel</span>
        </button>
        <button
          @click="showAddModal = true"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] bg-[#003D79] hover:bg-[#0055D4] text-white text-[12px] font-semibold transition"
        >
          <Plus class="w-3.5 h-3.5" />
          Tambah Vendor
        </button>
      </div>
    </div>

    <!-- 4 Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Total Vendor</p>
        <p class="text-2xl font-bold text-[#0F172A] mt-1">{{ cbm.vendors.length }}</p>
      </div>
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Vendor Existing Mandiri</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1">{{ existingCount }}</p>
      </div>
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Potensi Vendor Baru</p>
        <p class="text-2xl font-bold text-[#0055D4] mt-1">{{ cbm.vendors.length - existingCount }}</p>
      </div>
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Estimasi Potensi DPK</p>
        <p class="text-2xl font-bold text-[#0F172A] mt-1">Rp {{ totalVendorDpk }} M</p>
      </div>
    </div>

    <!-- 3 Matra Summary Cards (Mabes TNI, TNI AL, TNI AU) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
      <div
        v-for="m in cbm.vendorMatraSummaries"
        :key="m.code"
        @click="matraFilter = matraFilter === m.code ? '' : m.code"
        class="cursor-pointer bg-white rounded-[12px] border p-4 transition"
        :class="matraFilter === m.code ? 'border-[#0055D4] ring-2 ring-blue-100' : 'border-slate-200 hover:border-slate-300'"
      >
        <div class="flex items-center justify-between">
          <span class="text-[14px] font-bold text-[#003D79]">{{ m.name }}</span>
          <span v-if="m.newCount > 0" class="px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold">
            +{{ m.newCount }} New
          </span>
        </div>
        <div class="grid grid-cols-2 gap-2 mt-3 text-[12px]">
          <div>
            <p class="text-[11px] text-[#64748B]">Total Vendor</p>
            <p class="font-bold text-[#0F172A]">{{ m.totalVendor }}</p>
          </div>
          <div>
            <p class="text-[11px] text-[#64748B]">Potensi DPK</p>
            <p class="font-bold text-[#0055D4]">Rp {{ m.potensiDpk }} M</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters & Vendor Table -->
    <div class="bg-white rounded-[12px] border border-slate-200 p-4">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 mb-4">
        <select v-model="filters.institution" class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px]">
          <option value="">Semua Institusi</option>
          <option value="TNI_AL">TNI AL</option>
          <option value="TNI_AU">TNI AU</option>
          <option value="MABES_TNI">Mabes TNI</option>
        </select>
        <select v-model="filters.level" class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px]">
          <option value="">Semua Level Vendor</option>
          <option value="L1">L1</option>
          <option value="L2">L2</option>
          <option value="L3">L3</option>
        </select>
        <select v-model="filters.jenisBelanja" class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px]">
          <option value="">Semua Jenis Belanja</option>
          <option value="Belanja Pegawai">Belanja Pegawai</option>
          <option value="Belanja Modal">Belanja Modal</option>
          <option value="Belanja Operasional">Belanja Operasional</option>
        </select>
        <select v-model="filters.status" class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px]">
          <option value="">Semua Status</option>
          <option value="Existing Mandiri">Existing Mandiri</option>
          <option value="On Progress">On Progress</option>
          <option value="Follow Up">Follow Up</option>
          <option value="Prospek Baru">Prospek Baru</option>
        </select>
        <input v-model="filters.search" type="text" placeholder="Cari nama vendor..." class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px]" />
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-[12px]">
          <thead>
            <tr class="border-b border-slate-200 text-[11px] font-semibold text-[#64748B] bg-slate-50">
              <th class="py-2.5 px-3">Nama Vendor</th>
              <th class="py-2.5 px-2">Institusi</th>
              <th class="py-2.5 px-2">Satker Terkait</th>
              <th class="py-2.5 px-2">Level</th>
              <th class="py-2.5 px-2">Jenis Belanja</th>
              <th class="py-2.5 px-2">Existing Bank</th>
              <th class="py-2.5 px-2">Potensi Bisnis</th>
              <th class="py-2.5 px-2">PIC Mandiri</th>
              <th class="py-2.5 px-2">Status</th>
              <th class="py-2.5 px-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="v in filteredVendors" :key="v.id" @click="selectedVendor = v" class="hover:bg-blue-50/40 cursor-pointer">
              <td class="py-2.5 px-3 font-semibold text-[#0F172A]">
                <span>{{ v.namaVendor }}</span>
                <span v-if="v.isNew" class="ml-1.5 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold">NEW</span>
              </td>
              <td class="py-2.5 px-2">{{ v.institutionName }}</td>
              <td class="py-2.5 px-2 text-[#64748B] max-w-[160px] truncate">{{ v.satkerName }}</td>
              <td class="py-2.5 px-2"><span class="px-2 py-0.5 rounded bg-blue-50 text-[#003D79] font-bold text-[11px]">{{ v.levelVendor }}</span></td>
              <td class="py-2.5 px-2 text-[#64748B]">{{ v.jenisBelanja }}</td>
              <td class="py-2.5 px-2">{{ v.existingBank }}</td>
              <td class="py-2.5 px-2 text-[#64748B] max-w-[180px] truncate">{{ v.potensiBisnis }}</td>
              <td class="py-2.5 px-2">{{ v.picMandiriName }}</td>
              <td class="py-2.5 px-2"><StatusBadge :status="v.status" /></td>
              <td class="py-2.5 px-3"><span class="text-[#0055D4] font-semibold">Detail</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Vendor Detail Drawer -->
    <div v-if="selectedVendor" class="fixed inset-0 z-50 flex justify-end bg-slate-900/30" @click.self="selectedVendor = null">
      <div class="w-full max-w-md bg-white h-full shadow-2xl border-l border-slate-200 flex flex-col">
        <div class="px-5 py-4 bg-[#00254D] text-white flex items-center justify-between">
          <div>
            <p class="text-[11px] text-sky-200">Level {{ selectedVendor.levelVendor }} • {{ selectedVendor.jenisBelanja }}</p>
            <h3 class="text-[15px] font-bold">{{ selectedVendor.namaVendor }}</h3>
          </div>
          <button @click="selectedVendor = null"><X class="w-4 h-4" /></button>
        </div>
        <div class="flex-1 overflow-y-auto p-5 space-y-3 text-[12px]">
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
            <p class="font-bold">Hubungan Ekosistem</p>
            <p>Institusi: <b>{{ selectedVendor.institutionName }}</b></p>
            <p>Satker Terkait: <b>{{ selectedVendor.satkerName }}</b></p>
            <p>Existing Bank: <b>{{ selectedVendor.existingBank }}</b></p>
          </div>
          <div class="p-3 rounded-lg border border-slate-200 space-y-1">
            <p class="font-bold">Potensi &amp; Produk</p>
            <p>Potensi DPK: <b>Rp {{ selectedVendor.estimasiDpkMiliar }} M</b></p>
            <p>Potensi Payroll: <b>{{ selectedVendor.potensiPayroll }} Karyawan</b></p>
            <p>Produk Existing: <b>{{ selectedVendor.produkExisting }}</b></p>
          </div>
          <div class="p-3 rounded-lg border border-slate-200 space-y-1">
            <p class="font-bold">PIC Vendor &amp; Mandiri</p>
            <p>PIC Vendor: <b>{{ selectedVendor.picVendorNama }}</b> ({{ selectedVendor.picVendorKontak }})</p>
            <p>PIC Mandiri: <b class="text-[#0055D4]">{{ selectedVendor.picMandiriName }}</b></p>
          </div>
          <div class="p-3 rounded-lg border border-slate-200 space-y-1">
            <p class="font-bold">Kendala &amp; Next Action</p>
            <p class="text-[#64748B]">Kendala: {{ selectedVendor.kendala }}</p>
            <p class="font-medium text-[#0F172A]">Next Action: {{ selectedVendor.nextAction }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Add Vendor Modal -->
    <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-lg p-5 space-y-4 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold">Tambah Vendor Baru</h3>
          <button @click="showAddModal = false"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="submitVendor" class="space-y-3">
          <div>
            <label class="block font-semibold mb-1">Nama Vendor</label>
            <input v-model="vForm.namaVendor" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          </div>
          <div class="grid grid-cols-3 gap-2">
            <select v-model="vForm.institutionCode" class="px-3 py-2 rounded-lg border border-slate-200">
              <option value="TNI_AL">TNI AL</option>
              <option value="TNI_AU">TNI AU</option>
              <option value="MABES_TNI">Mabes TNI</option>
            </select>
            <select v-model="vForm.levelVendor" class="px-3 py-2 rounded-lg border border-slate-200">
              <option value="L1">L1</option>
              <option value="L2">L2</option>
              <option value="L3">L3</option>
            </select>
            <select v-model="vForm.jenisBelanja" class="px-3 py-2 rounded-lg border border-slate-200">
              <option value="Belanja Modal">Belanja Modal</option>
              <option value="Belanja Operasional">Belanja Operasional</option>
              <option value="Belanja Pegawai">Belanja Pegawai</option>
            </select>
          </div>
          <div>
            <label class="block font-semibold mb-1">Potensi Bisnis</label>
            <input v-model="vForm.potensiBisnis" required class="w-full px-3 py-2 rounded-lg border border-slate-200" placeholder="Giro, Kopra, Payroll..." />
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" @click="showAddModal = false" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#003D79] text-white font-semibold">Simpan Vendor</button>
          </div>
        </form>
      </div>
    </div>
    
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { Plus, GitBranch, X, Upload, Download } from '@lucide/vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import StatusBadge from '@/components/StatusBadge.vue'
import { exportToExcel, parseExcelOrCsv } from '@/utils/exportHelpers'

const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()

const showHierarchy = ref(true)
const selectedVendor = ref(null)
const showAddModal = ref(false)
const isImporting = ref(false)
const isExporting = ref(false)

const matraFilter = ref('')
const filters = reactive({ institution: '', level: '', jenisBelanja: '', status: '', search: '' })
const vForm = reactive({
  namaVendor: '', institutionCode: 'MABES_TNI', matraCodes: ['MABES_TNI'], levelVendor: 'L1', jenisBelanja: 'Belanja Operasional',
  satkerName: 'Satker Mabes TNI — Umum', existingBank: 'Non-Mandiri', potensiBisnis: '',
  estimasiDpkMiliar: 5.0, potensiPayroll: 50, produkExisting: 'Belum Ada',
  picVendorNama: 'PIC Simulasi', picVendorKontak: '-', picMandiriName: auth.user?.name || 'Rizky Maulana',
  status: 'Prospek Baru', kendala: '-', nextAction: 'Penjadwalan kunjungan awal',
})

const existingCount = computed(() => cbm.vendors.filter((v) => v.status === 'Existing Mandiri').length)
const totalVendorDpk = computed(() =>
  cbm.vendors.reduce((s, v) => s + (Number(v.estimasiDpkMiliar) || 0), 0).toFixed(1)
)
const l1Vendors = computed(() => cbm.vendors.filter((v) => v.levelVendor === 'L1'))
function childVendors(parentId) {
  return cbm.vendors.filter((v) => v.parentVendorId === parentId)
}

const filteredVendors = computed(() =>
  cbm.vendors.filter((v) => {
    if (matraFilter.value) {
      const codes = Array.isArray(v.matraCodes) && v.matraCodes.length
        ? v.matraCodes
        : [(v.satkerName || '').toLowerCase().includes('tni al') ? 'TNI_AL' : (v.satkerName || '').toLowerCase().includes('tni au') ? 'TNI_AU' : 'MABES_TNI']
      if (!codes.includes(matraFilter.value)) return false
    }
    if (filters.institution && v.institutionCode !== filters.institution) return false
    if (filters.level && v.levelVendor !== filters.level) return false
    if (filters.jenisBelanja && v.jenisBelanja !== filters.jenisBelanja) return false
    if (filters.status && v.status !== filters.status) return false
    if (filters.search && !v.namaVendor.toLowerCase().includes(filters.search.toLowerCase())) return false
    return true
  })
)

function submitVendor() {
  cbm.addVendor({ ...vForm }, auth.user?.name)
  ui.notify('Vendor baru berhasil ditambahkan')
  showAddModal.value = false
  vForm.namaVendor = ''
  vForm.potensiBisnis = ''
}

function handleExport() {
  const rows = filteredVendors.map((v) => ({
    'Nama Vendor': v.namaVendor,
    Institusi: v.institutionName,
    'Satker Terkait': v.satkerName,
    Level: v.levelVendor,
    'Jenis Belanja': v.jenisBelanja,
    'Existing Bank': v.existingBank,
    'Potensi Bisnis': v.potensiBisnis,
    'PIC Mandiri': v.picMandiriName,
    Status: v.status,
    'Estimasi DPK (M)': Number(v.estimasiDpkMiliar) || 0,
  }))

  isExporting.value = true
  const today = new Date().toISOString().slice(0, 10)
  exportToExcel(rows, 'Vendor Ecosystem', `Export_Vendor_${today}`)
  ui.notify(`Diexport ${rows.length} data vendor ke Excel`)
  isExporting.value = false
}

async function handleImport(e) {
  const file = e.target.files[0]
  if (!file) return

  isImporting.value = true
  try {
    const rows = await parseExcelOrCsv(file)
    const userName = auth.user?.name || 'System'

    const pick = (row, keys) => {
      const entries = Object.entries(row || {})
      for (const k of keys) {
        const found = entries.find(
          ([ek]) =>
            ek.toLowerCase().replace(/[^a-z0-9]/g, '') === k.toLowerCase().replace(/[^a-z0-9]/g, '')
        )
        if (found && found[1] !== undefined && found[1] !== null && String(found[1]).trim() !== '') {
          return found[1]
        }
      }
      return null
    }

    let added = 0
    let skipped = 0

    for (const row of rows) {
      const nama = pick(row, ['Nama Vendor', 'namaVendor', 'Nama', 'Vendor', 'NAMA_VENDOR'])
      if (!nama) {
        skipped++
        continue
      }

      const institutionRaw = pick(row, ['Institusi', 'institutionCode', 'Core', 'Matra'])
      let institutionCode = 'MABES_TNI'
      if (institutionRaw) {
        const s = String(institutionRaw).toUpperCase()
        if (s.includes('AL')) institutionCode = 'TNI_AL'
        else if (s.includes('MABES')) institutionCode = 'MABES_TNI'
        else institutionCode = 'TNI_AU'
      }

      const levelRaw = pick(row, ['Level', 'levelVendor', 'Level Vendor'])
      let levelVendor = 'L1'
      if (levelRaw) {
        const s = String(levelRaw).trim()
        if (['L1', 'L2', 'L3'].includes(s)) levelVendor = s
      }

      const jenisRaw = pick(row, ['Jenis Belanja', 'jenisBelanja'])
      let jenisBelanja = 'Belanja Operasional'
      if (jenisRaw) {
        const s = String(jenisRaw).trim()
        if (['Belanja Pegawai', 'Belanja Modal', 'Belanja Operasional'].includes(s)) {
          jenisBelanja = s
        }
      }

      const existingBankRaw = pick(row, ['Existing Bank', 'existingBank'])
      let existingBank = 'Non-Mandiri'
      if (existingBankRaw) {
        existingBank = String(existingBankRaw).toLowerCase().includes('mandiri') ? 'Mandiri' : 'Non-Mandiri'
      }

      const potensiBisnis = pick(row, ['Potensi Bisnis', 'potensiBisnis']) || '-'
      const picMandiriName = pick(row, ['PIC Mandiri', 'picMandiriName']) || auth.user?.name || '-'
      const statusRaw = pick(row, ['Status', 'status'])
      let status = 'Prospek Baru'
      if (statusRaw) {
        const s = String(statusRaw).trim()
        if (['Existing Mandiri', 'On Progress', 'Follow Up', 'Prospek Baru'].includes(s)) {
          status = s
        }
      }

      const estimasiDpkRaw = pick(row, ['Estimasi DPK (M)', 'estimasiDpkMiliar', 'DPK'])
      const estimasiDpkMiliar = estimasiDpkRaw !== null ? Number(String(estimasiDpkRaw).replace(/[^0-9.,]/g, '').replace(',', '.')) || 0 : 0

      cbm.addVendor(
        {
          namaVendor: String(nama).trim(),
          institutionCode,
          matraCodes: [institutionCode],
          levelVendor,
          jenisBelanja,
          satkerName: '-',
          existingBank,
          potensiBisnis,
          estimasiDpkMiliar,
          picVendorNama: '-',
          picVendorKontak: '-',
          picMandiriName,
          status,
          kendala: '-',
          nextAction: 'Penjadwalan kunjungan awal',
        },
        userName
      )
      added++
    }

    ui.notify(`Import selesai: ${added} vendor ditambahkan, ${skipped} baris dilewati`)
  } catch (err) {
    ui.notify('Gagal mengimpor file: ' + err.message)
  } finally {
    isImporting.value = false
    e.target.value = ''
  }
}
</script>
