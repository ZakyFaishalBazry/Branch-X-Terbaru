<template>
  <div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="text-[18px] font-bold text-[#0F172A]">Data Potensi — Vendor Ecosystem</h2>
        <p class="text-[12px] text-[#64748B]">Pemetaan vendor level L1, L2, dan L3 pada belanja pegawai, modal, dan operasional.</p>
      </div>
            <div class="flex flex-wrap items-center gap-2">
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
    <!-- 3 Matra Summary Cards (Mabes TNI, TNI AL, TNI AU) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
      <div
        v-for="m in cbm.vendorMatraSummaries"
        :key="m.code"
        @click="matraFilter = matraFilter === m.code ? '' : m.code"
        class="cursor-pointer bg-white rounded-xl border overflow-hidden shadow-xs transition"
        :class="matraFilter === m.code ? 'border-[#0055D4] ring-2 ring-blue-100' : 'border-slate-200 hover:border-slate-300'"
      >
        <div
          class="px-4 py-3 text-white flex items-center justify-between gap-2 bg-gradient-to-r"
          :class="m.code === 'TNI_AL' ? 'from-[#0284C7] to-[#0EA5E9]' : m.code === 'TNI_AU' ? 'from-[#0D9488] to-[#14B8A6]' : 'from-[#0F172A] to-[#1E3A8A]'"
        >
          <div class="flex items-center gap-2 min-w-0">
            <span class="w-7 h-7 rounded-lg bg-white/90 flex items-center justify-center shrink-0 p-0.5">
              <img :src="institutionLogos[m.code] || logoTni" :alt="m.name" class="w-full h-full object-contain" />
            </span>
            <span class="text-[14px] font-bold truncate">{{ m.name }}</span>
          </div>
          <span v-if="m.newCount > 0" class="px-2 py-0.5 rounded-full bg-emerald-400/20 border border-emerald-200/40 text-white text-[11px] font-bold shrink-0">
            +{{ m.newCount }} New
          </span>
        </div>
        <div class="grid grid-cols-2 gap-3 p-4">
          <div>
            <p class="text-xs font-medium text-slate-600">Total Vendor</p>
            <p class="text-lg font-bold text-[#0F172A] mt-0.5 tabular-nums">{{ m.totalVendor }}</p>
          </div>
          <div>
            <p class="text-xs font-medium text-slate-600">Potensi DPK</p>
            <p class="text-lg font-bold text-[#0055D4] mt-0.5 tabular-nums">Rp {{ m.potensiDpk }} M</p>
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
        <select v-model="filters.satker" class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px]">
          <option value="">Semua Satker</option>
          <option v-for="s in cbm.satkers" :key="s.id" :value="s.id">{{ s.kodeSatker }} — {{ s.namaSatker }}</option>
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
              <td class="py-2.5 px-2 text-[#64748B] max-w-[160px] truncate">{{ getSatkerName(v) }}</td>
              <td class="py-2.5 px-2"><span class="px-2 py-0.5 rounded bg-blue-50 text-[#003D79] font-bold text-[11px]">{{ v.levelVendor }}</span></td>
              <td class="py-2.5 px-2 text-[#64748B]">{{ v.jenisBelanja }}</td>
              <td class="py-2.5 px-2">{{ v.existingBank }}</td>
              <td class="py-2.5 px-2 text-[#64748B] max-w-[180px] truncate">{{ v.potensiBisnis }}</td>
              <td class="py-2.5 px-2">{{ v.picMandiriName }}</td>
              <td class="py-2.5 px-3" @click.stop>
                <div class="inline-flex items-center gap-1.5">
                  <router-link
                    :to="`/potensi/vendor/${v.id}`"
                    class="inline-flex items-center gap-1 px-2 py-1 rounded bg-slate-100 hover:bg-[#0055D4] hover:text-white text-[#003D79] text-[11px] font-semibold transition"
                  >
                    Detail
                  </router-link>
                  <button
                    @click="deletingVendor = v"
                    class="inline-flex items-center gap-1 px-2 py-1 rounded bg-slate-100 hover:bg-red-600 hover:text-white text-red-600 text-[11px] font-semibold transition"
                    title="Hapus Vendor"
                  >
                    <Trash2 class="w-3 h-3" /> Hapus
                  </button>
                </div>
              </td>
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
            <p>Satker Terkait: <b>{{ getSatkerName(selectedVendor) }}</b></p>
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
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-5 space-y-4 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold">Tambah Vendor Baru</h3>
          <button @click="showAddModal = false"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="submitVendor" class="space-y-3">
          <div>
            <label class="block font-semibold mb-1">Nama Vendor</label>
            <input v-model="vForm.namaVendor" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <select v-model="vForm.institutionCode" class="px-3 py-2 rounded-lg border border-slate-200">
              <option value="TNI_AL">TNI AL</option>
              <option value="TNI_AU">TNI AU</option>
              <option value="MABES_TNI">Mabes TNI</option>
            </select>
            <select v-model="vForm.satkerId" class="px-3 py-2 rounded-lg border border-slate-200">
              <option value="">Pilih Satker</option>
              <option v-for="s in cbm.satkers" :key="s.id" :value="s.id">{{ s.kodeSatker }} — {{ s.namaSatker }}</option>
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

    <!-- Import Summary Modal -->
    <div v-if="importSummary" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-md max-h-[90vh] overflow-y-auto p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-[#003D79]">Hasil Import Excel</h3>
          <button @click="importSummary = null"><X class="w-4 h-4" /></button>
        </div>
        <div class="grid grid-cols-3 gap-2.5 text-center">
          <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200">
            <p class="text-[11px] text-emerald-700 font-semibold">Baru Ditambah</p>
            <p class="text-2xl font-bold text-emerald-700">{{ importSummary.added }}</p>
          </div>
          <div class="p-3 rounded-lg bg-blue-50 border border-blue-200">
            <p class="text-[11px] text-[#003D79] font-semibold">Diperbarui</p>
            <p class="text-2xl font-bold text-[#003D79]">{{ importSummary.updated }}</p>
          </div>
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
            <p class="text-[11px] text-[#64748B] font-semibold">Dilewati</p>
            <p class="text-2xl font-bold text-amber-600">{{ importSummary.skipped }}</p>
          </div>
        </div>
        <div class="flex justify-end">
          <button @click="importSummary = null" class="px-4 py-2 rounded-lg bg-[#003D79] text-white text-[12px] font-semibold">Tutup</button>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="deletingVendor" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-sm max-h-[90vh] overflow-y-auto p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-red-600">Hapus Vendor</h3>
          <button @click="deletingVendor = null"><X class="w-4 h-4" /></button>
        </div>
        <p class="text-[#334155]">
          Apakah Anda yakin ingin menghapus <strong>{{ deletingVendor.namaVendor }}</strong> ({{ deletingVendor.levelVendor }})? Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="flex justify-end gap-2 pt-1">
          <button type="button" @click="deletingVendor = null" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
          <button type="button" @click="confirmDeleteVendor" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold">Ya, Hapus</button>
        </div>
      </div>
    </div>
    
  </div>
</template>

<script setup>
import logoTni from '@/assets/Tentara Nasional Indonesia (TNI) Logo - Colored - zonalogo.com.svg'
import logoTniAl from '@/assets/TNI Angkatan Laut (AL) Logo - Colored - zonalogo.com.svg'
import logoTniAu from '@/assets/TNI Angkatan Udara (AU) Logo - Colored - zonalogo.com.svg'

const institutionLogos = {
  TNI_AL: logoTniAl,
  TNI_AU: logoTniAu,
  MABES_TNI: logoTni,
}
import { ref, reactive, computed, onMounted, watch } from 'vue'
import { Plus, GitBranch, X, Upload, Download, Trash2 } from '@lucide/vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import { exportToExcel, parseExcelOrCsv } from '@/utils/exportHelpers'

const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()

const showHierarchy = ref(true)
const selectedVendor = ref(null)
const deletingVendor = ref(null)
const showAddModal = ref(false)
const isImporting = ref(false)
const importSummary = ref(null)
const isExporting = ref(false)

const matraFilter = ref('')
const filters = reactive({ institution: '', satker: '', level: '', jenisBelanja: '', search: '' })
const vForm = reactive({
  namaVendor: '', institutionCode: 'MABES_TNI', matraCodes: ['MABES_TNI'], levelVendor: 'L1', jenisBelanja: 'Belanja Operasional',
  satkerId: '', satkerName: '', existingBank: 'Non-Mandiri', potensiBisnis: '',
  estimasiDpkMiliar: 5.0, potensiPayroll: 50, produkExisting: 'Belum Ada',
  picVendorNama: 'PIC Simulasi', picVendorKontak: '-', picMandiriName: auth.user?.name || 'Rizky Maulana',
  status: 'Prospek Baru', kendala: '-', nextAction: 'Penjadwalan kunjungan awal',
})

// Saat pilih satker dari dropdown, ambil nama satker dari master data cbm.satkers
watch(() => vForm.satkerId, (newId) => {
  if (!newId) {
    vForm.satkerName = ''
    return
  }
  const s = cbm.satkers.find((satker) => satker.id === Number(newId))
  vForm.satkerName = s ? s.namaSatker : ''
})

async function loadVendors() {
  await cbm.fetchVendors()
}

onMounted(() => {
  loadVendors()
})

const existingCount = computed(() => cbm.vendors.filter((v) => v.status === 'Existing Mandiri').length)
const totalVendorDpk = computed(() =>
  cbm.vendors.reduce((s, v) => s + (Number(v.estimasiDpkMiliar) || 0), 0).toFixed(1)
)
const l1Vendors = computed(() => cbm.vendors.filter((v) => v.levelVendor === 'L1'))

// Ambil nama satker dari master data cbm.satkers berdasarkan satkerId,
// fallback ke satkerName dari vendor jika tidak ditemukan di master
function getSatkerName(vendor) {
  if (!vendor) return '-'
  const s = cbm.satkers.find((satker) => satker.id === Number(vendor.satkerId))
  if (s) return s.namaSatker
  return vendor.satkerName || '-'
}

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
    if (filters.satker && Number(v.satkerId) !== Number(filters.satker)) return false
    if (filters.level && v.levelVendor !== filters.level) return false
    if (filters.jenisBelanja && v.jenisBelanja !== filters.jenisBelanja) return false
    if (filters.search && !v.namaVendor.toLowerCase().includes(filters.search.toLowerCase())) return false
    return true
  })
)

function submitVendor() {
  // Pastikan satkerName diambil dari master data cbm.satkers (bukan hanya input form)
  let finalSatkerName = vForm.satkerName
  if (vForm.satkerId) {
    const s = cbm.satkers.find((satker) => satker.id === Number(vForm.satkerId))
    if (s) finalSatkerName = s.namaSatker
  }

  cbm.addVendor({
    ...vForm,
    satkerId: vForm.satkerId || undefined,
    satkerName: finalSatkerName,
  }, auth.user?.name)

  ui.notify('Vendor baru berhasil ditambahkan')
  showAddModal.value = false
  vForm.namaVendor = ''
  vForm.satkerId = ''
  vForm.satkerName = ''
  vForm.potensiBisnis = ''
}

// Kolom export/import yang shared — selalu simetris antara keduanya
const VENDOR_COLUMNS = [
  { header: 'Nama Vendor', key: 'namaVendor', default: '-', parse: (v) => String(v || '-') },
  { header: 'Institusi', key: 'institutionName', default: '-', parse: (v) => String(v || '-') },
  { header: 'Satker Terkait', key: 'satkerId', default: '-', parse: (satkerId) => getSatkerName({ satkerId, satkerName: '-' }) || '-' },
  { header: 'Level', key: 'levelVendor', default: 'L1', parse: (v) => String(v || 'L1') },
  { header: 'Jenis Belanja', key: 'jenisBelanja', default: 'Belanja Operasional', parse: (v) => String(v || 'Belanja Operasional') },
  { header: 'Existing Bank', key: 'existingBank', default: 'Non-Mandiri', parse: (v) => String(v || 'Non-Mandiri') },
  { header: 'Potensi Bisnis', key: 'potensiBisnis', default: '-', parse: (v) => String(v || '-') },
  { header: 'PIC Mandiri', key: 'picMandiriName', default: '-', parse: (v) => String(v || '-') },
  { header: 'Status', key: 'status', default: 'Prospek Baru', parse: (v) => String(v || 'Prospek Baru') },
  { header: 'Estimasi DPK (M)', key: 'estimasiDpkMiliar', default: 0, parse: (v) => Number(v) || 0 },
  { header: 'Potensi Payroll', key: 'potensiPayroll', default: 0, parse: (v) => Number(v) || 0 },
  { header: 'Produk Existing', key: 'produkExisting', default: '-', parse: (v) => String(v || '-') },
  { header: 'PIC Vendor', key: 'picVendorNama', default: '-', parse: (v) => String(v || '-') },
  { header: 'Kontak PIC Vendor', key: 'picVendorKontak', default: '-', parse: (v) => String(v || '-') },
  { header: 'Kendala', key: 'kendala', default: '-', parse: (v) => String(v || '-') },
  { header: 'Next Action', key: 'nextAction', default: 'Penjadwalan kunjungan awal', parse: (v) => String(v || 'Penjadwalan kunjungan awal') },
]

// Helper: ambil header kolom dari VENDOR_COLUMNS berdasarkan nama header
function colFor(header) {
  const col = VENDOR_COLUMNS.find((c) => c.header === header)
  return col ? col.header : header
}

function handleExport() {
  const rows = filteredVendors.value.map((v) => {
    const row = {}
    for (const col of VENDOR_COLUMNS) {
      row[col.header] = col.parse(v[col.key])
    }
    return row
  })

  if (rows.length === 0) {
    ui.notify('Tidak ada data vendor yang dapat diekspor. Silakan sesuaikan filter atau tambah vendor terlebih dahulu.')
    return
  }

  isExporting.value = true
  try {
    const today = new Date().toISOString().slice(0, 10)
    exportToExcel(rows, 'Vendor Ecosystem', `Export_Vendor_${today}`)
    ui.notify(`Diexport ${rows.length} data vendor ke Excel`)
  } catch (err) {
    ui.notify('Gagal mengexport Excel: ' + err.message)
    console.error('Export error:', err)
  } finally {
    isExporting.value = false
  }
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
    let updated = 0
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

      // Field dengan parsing khusus
      const estimasiDpkRaw = pick(row, ['Estimasi DPK (M)', 'estimasiDpkMiliar', 'DPK'])
      const estimasiDpkMiliar = estimasiDpkRaw !== null ? Number(String(estimasiDpkRaw).replace(/[^0-9.,]/g, '').replace(',', '.')) || 0 : 0

      // Field sederhana — menggunakan header yang sama dengan VENDOR_COLUMNS agar export↔import selaras
      const satkerName = pick(row, [colFor('Satker Terkait')]) || '-'
      const potensiPayrollRaw = pick(row, [colFor('Potensi Payroll')])
      const potensiPayroll = potensiPayrollRaw !== null ? Number(String(potensiPayrollRaw).replace(/[^0-9]/g, '')) || 0 : 0
      const produkExisting = pick(row, [colFor('Produk Existing')]) || '-'
      const picVendorNama = pick(row, [colFor('PIC Vendor')]) || '-'
      const picVendorKontak = pick(row, [colFor('Kontak PIC Vendor')]) || '-'
      const kendala = pick(row, [colFor('Kendala')]) || '-'
      const nextActionRaw = pick(row, [colFor('Next Action')])
      const nextAction = nextActionRaw || 'Penjadwalan kunjungan awal'

      const namaStr = String(nama).trim()
      const payload = {
        namaVendor: namaStr,
        institutionCode,
        matraCodes: [institutionCode],
        levelVendor,
        jenisBelanja,
        satkerName,
        existingBank,
        potensiBisnis,
        estimasiDpkMiliar,
        potensiPayroll,
        produkExisting,
        picVendorNama,
        picVendorKontak,
        picMandiriName,
        status,
        kendala,
        nextAction,
      }

      const existing = cbm.vendors.find((v) => v.namaVendor.toLowerCase() === namaStr.toLowerCase())
      if (existing) {
        Object.assign(existing, payload)
        cbm.persist('cbm_vendors', cbm.vendors)
        updated++
      } else {
        cbm.addVendor(payload, userName)
        added++
      }
    }

    importSummary.value = { added, updated, skipped }
    ui.notify(`Import selesai: ${added} baru, ${updated} diperbarui, ${skipped} dilewati`)
  } catch (err) {
    ui.notify('Gagal mengimpor file: ' + err.message)
  } finally {
    isImporting.value = false
    e.target.value = ''
  }
}

function confirmDeleteVendor() {
  if (!deletingVendor.value) return
  const target = deletingVendor.value
  cbm.deleteVendor(target.id, auth.user?.name)
  if (selectedVendor.value?.id === target.id) selectedVendor.value = null
  deletingVendor.value = null
  ui.notify(`Vendor "${target.namaVendor}" berhasil dihapus`)
}
</script>
