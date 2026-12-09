<template>
  <div v-if="satker" class="space-y-5">
    <!-- Top Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <router-link to="/potensi/satker" class="inline-flex items-center gap-1 text-[12px] font-semibold text-[#0055D4] hover:underline mb-1">
          <ArrowLeft class="w-3.5 h-3.5" /> Kembali ke Satker &amp; Payroll
        </router-link>
        <div class="flex items-center gap-2.5 flex-wrap">
          <h2 class="text-[18px] font-bold text-[#0F172A]">{{ satker.namaSatker }}</h2>
          <StatusBadge :status="satker.status" />
          <StatusBadge :status="satker.prioritas" />
        </div>
        <p class="text-[12px] text-[#64748B]">{{ satker.kodeSatker }} • {{ satker.institutionName }} • Jenis: {{ satker.jenisSatker }}</p>
      </div>
    </div>

    <!-- 4 Tabs -->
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
        <div v-if="activeTab === 'ringkasan'" class="space-y-4">
          <div class="flex justify-end">
            <button
              @click="openEditSummary"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[8px] border border-slate-200 bg-white hover:bg-slate-50 text-[12px] font-semibold text-[#003D79] transition"
            >
              <Pencil class="w-3.5 h-3.5" /> Edit PIC &amp; Next Action
            </button>
          </div>
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 text-[12px]">
          <div class="bg-slate-50 rounded-[10px] border border-slate-200 p-4 space-y-2">
            <h3 class="text-[13px] font-bold text-[#0F172A] mb-2">Profil &amp; Penetrasi Satker</h3>
            <div class="flex justify-between"><span class="text-[#64748B]">Kode Satker</span><b>{{ satker.kodeSatker }}</b></div>
            <div class="flex justify-between"><span class="text-[#64748B]">Institusi</span><b>{{ satker.institutionName }}</b></div>
            <div class="flex justify-between"><span class="text-[#64748B]">Jenis Satker</span><b>{{ satker.jenisSatker }}</b></div>
            <div class="flex justify-between"><span class="text-[#64748B]">Jumlah Personel</span><b>{{ formatNum(satker.jumlahPersonel) }}</b></div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Payroll di Mandiri</span>
              <b class="text-[#003D79]">{{ formatNum(eksistingMandiri) }}</b>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Potensi Second Account (Bank Lain)</span>
              <b class="text-amber-700">{{ formatNum(potensiPayrollVal) }}</b>
            </div>
            <div class="border-t border-slate-200 my-1.5 pt-1.5 space-y-2">
              <div class="flex justify-between items-center">
                <span class="text-[#64748B]">Bank Payroll</span>
                <span
                  class="px-2 py-0.5 rounded text-[11px] font-semibold"
                  :class="(satker.payrollBank || 'Mandiri') === 'Mandiri' ? 'bg-blue-50 text-[#003D79]' : 'bg-amber-50 text-amber-700'"
                >
                  {{ satker.payrollBank || 'Mandiri' }}
                </span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-[#64748B]">Bank Tunkin</span>
                <span
                  class="px-2 py-0.5 rounded text-[11px] font-semibold"
                  :class="(satker.tunkinBank || 'Bank Lain') === 'Mandiri' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'"
                >
                  {{ satker.tunkinBank || 'Bank Lain' }}
                </span>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-[10px] border border-slate-200 p-4 space-y-2">
            <h3 class="text-[13px] font-bold text-[#0F172A] mb-2">PIC Satker (Eksternal)</h3>
            <div class="flex justify-between"><span class="text-[#64748B]">Nama</span><b>{{ satker.picSatker?.nama || 'Belum Ditetapkan' }}</b></div>
            <div class="flex justify-between"><span class="text-[#64748B]">Jabatan</span><b>{{ satker.picSatker?.jabatan || '-' }}</b></div>
            <div class="flex justify-between"><span class="text-[#64748B]">Bagian / Unit</span><b>{{ satker.picSatker?.bagianUnit || '-' }}</b></div>
            <div class="flex justify-between"><span class="text-[#64748B]">Kontak</span><b>{{ satker.picSatker?.nomorKontak || '-' }}</b></div>
            <div class="flex justify-between"><span class="text-[#64748B]">Email</span><b>{{ satker.picSatker?.email || '-' }}</b></div>
            <div class="flex justify-between items-center pt-1">
              <span class="text-[#64748B]">Status Hubungan</span>
              <StatusBadge :status="satker.picSatker?.statusHubungan || 'Belum Ada PIC'" />
            </div>
          </div>

          <div class="bg-white rounded-[10px] border border-slate-200 p-4 space-y-2.5">
            <h3 class="text-[13px] font-bold text-[#0F172A] mb-2">PIC Akuisisi Mandiri</h3>
            <div class="flex justify-between"><span class="text-[#64748B]">Nama Pegawai</span><b class="text-[#003D79]">{{ satker.picMandiriName }}</b></div>
            <div class="flex justify-between"><span class="text-[#64748B]">Last Meeting</span><b>{{ satker.lastMeeting }}</b></div>
            <div class="flex justify-between"><span class="text-[#64748B]">Target Closing</span><b>{{ satker.targetClosing }}</b></div>
            <div>
              <p class="text-[#64748B] mb-1">Next Action</p>
              <p class="p-2.5 rounded-lg bg-blue-50/60 border border-blue-100 text-[#0F172A] font-medium">{{ satker.nextAction }}</p>
            </div>
          </div>
          </div>
        </div>

        <!-- Tab 2: Produk & Potensi -->
        <div v-if="activeTab === 'produk'" class="space-y-3">
          <div class="flex items-center justify-between">
            <p class="text-[12px] text-[#64748B]">Potensi &amp; realisasi produk pada satker ini.</p>
            <button
              @click="openEditProducts"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[8px] border border-slate-200 bg-white hover:bg-slate-50 text-[12px] font-semibold text-[#003D79] transition"
            >
              <Pencil class="w-3.5 h-3.5" /> Edit Target &amp; Realisasi Produk
            </button>
          </div>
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
                <td class="py-2.5 px-3 text-right">{{ formatProd(p.existing, p.produk) }}</td>
                <td class="py-2.5 px-3 text-right text-amber-700 font-medium">{{ formatProd(p.potensiTambahan, p.produk) }}</td>
                <td class="py-2.5 px-3 text-right">{{ formatProd(p.targetAkuisisi, p.produk) }}</td>
                <td class="py-2.5 px-3 text-right font-bold text-[#0055D4]">{{ formatProd(p.realisasi, p.produk) }}</td>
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

        <!-- Tab 3: Aktivitas & Follow Up -->
        <div v-if="activeTab === 'aktivitas'" class="space-y-3">
          <div class="flex items-center justify-between">
            <p class="text-[12px] text-[#64748B]">Riwayat pertemuan dan tindak lanjut akuisisi.</p>
            <button
              @click="showActivityModal = true"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[8px] bg-[#003D79] hover:bg-[#0055D4] text-white text-[12px] font-semibold transition"
            >
              <Plus class="w-3.5 h-3.5" /> Tambah Aktivitas
            </button>
          </div>
          <div v-for="act in satkerActivities" :key="act.id" class="p-3.5 rounded-[10px] border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[12px]">
            <div>
              <div class="flex items-center gap-2">
                <span class="font-bold text-[#003D79]">{{ act.jenisAktivitas }}</span>
                <span class="text-[#64748B]">• {{ act.tanggal }}</span>
                <StatusBadge :status="act.status" />
              </div>
              <p class="text-[#0F172A] mt-1">{{ act.hasilPertemuan }}</p>
              <p class="text-[11px] text-[#64748B] mt-0.5">Next Action: {{ act.nextAction }} (Due: {{ act.dueDate }})</p>
            </div>
            <span class="text-[11px] font-semibold text-[#64748B] shrink-0">PIC: {{ act.picMandiriName }}</span>
          </div>
          <p v-if="satkerActivities.length === 0" class="text-[12px] text-[#64748B] py-4 text-center">
            Belum ada riwayat aktivitas tercatat untuk satker ini.
          </p>
        </div>

        <!-- Tab 4: Vendor Terkait -->
        <div v-if="activeTab === 'vendor'" class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-[12px]">
            <thead>
              <tr class="border-b border-slate-200 text-[11px] font-semibold text-[#64748B] bg-slate-50">
                <th class="py-2.5 px-3">Nama Vendor</th>
                <th class="py-2.5 px-3">Level</th>
                <th class="py-2.5 px-3">Kategori Belanja</th>
                <th class="py-2.5 px-3">Peluang Bisnis</th>
                <th class="py-2.5 px-3">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="v in relatedVendors" :key="v.id">
                <td class="py-2.5 px-3 font-semibold text-[#0F172A]">{{ v.namaVendor }}</td>
                <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded bg-blue-50 text-[#003D79] font-bold text-[11px]">{{ v.levelVendor }}</span></td>
                <td class="py-2.5 px-3 text-[#64748B]">{{ v.jenisBelanja }}</td>
                <td class="py-2.5 px-3 text-[#64748B]">{{ v.potensiBisnis }}</td>
                <td class="py-2.5 px-3"><StatusBadge :status="v.status" /></td>
              </tr>
              <tr v-if="relatedVendors.length === 0">
                <td colspan="5" class="py-6 text-center text-[#64748B]">Belum ada vendor terhubung dengan satker ini.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Edit PIC & Next Action -->
    <div v-if="showSummaryModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-5 space-y-4">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-[#0F172A]">Edit PIC &amp; Next Action</h3>
          <button @click="showSummaryModal = false" class="text-slate-400 hover:text-slate-700"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="submitSummaryEdit" class="space-y-3 text-[12px]">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold mb-1">Nama PIC Satker</label>
              <input v-model="summaryForm.picNama" class="w-full px-3 py-2 rounded-lg border border-slate-200" placeholder="Contoh: Kolonel Budi" />
            </div>
            <div>
              <label class="block font-semibold mb-1">Jabatan</label>
              <input v-model="summaryForm.picJabatan" class="w-full px-3 py-2 rounded-lg border border-slate-200" placeholder="Kepala Keuangan" />
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold mb-1">Kontak</label>
              <input v-model="summaryForm.picKontak" class="w-full px-3 py-2 rounded-lg border border-slate-200" placeholder="0812..." />
            </div>
            <div>
              <label class="block font-semibold mb-1">Status Hubungan</label>
              <select v-model="summaryForm.statusHubungan" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="Aktif & Kooperatif">Aktif &amp; Kooperatif</option>
                <option value="Perlu Pendekatan">Perlu Pendekatan</option>
                <option value="Belum Ada PIC">Belum Ada PIC</option>
              </select>
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold mb-1">Target Closing</label>
              <input v-model="summaryForm.targetClosing" type="date" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            </div>
            <div>
              <label class="block font-semibold mb-1">Status Satker</label>
              <select v-model="summaryForm.status" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="On Track">On Track</option>
                <option value="On Progress">On Progress</option>
                <option value="Follow Up">Follow Up</option>
                <option value="Blocked">Blocked</option>
                <option value="Closed">Closed</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block font-semibold mb-1">Next Action</label>
            <textarea v-model="summaryForm.nextAction" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-200"></textarea>
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" @click="showSummaryModal = false" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#003D79] text-white font-semibold">Simpan</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Edit Produk & Potensi -->
    <div v-if="showProductsModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-2xl p-5 space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-[#0F172A]">Edit Target &amp; Realisasi Produk</h3>
          <button @click="showProductsModal = false" class="text-slate-400 hover:text-slate-700"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="submitProductsEdit" class="space-y-3 text-[12px]">
          <div class="space-y-2">
            <div v-for="item in editableProducts" :key="item.produk" class="grid grid-cols-12 gap-2 items-center p-2 rounded-lg bg-slate-50 border border-slate-200">
              <span class="col-span-4 font-semibold text-[#0F172A]">{{ item.produk }}</span>
              <div class="col-span-4">
                <label class="block text-[10px] text-[#64748B]">Target Akuisisi</label>
                <input v-model.number="item.targetAkuisisi" type="number" step="0.1" min="0" class="w-full px-2 py-1 rounded border border-slate-200 bg-white" />
              </div>
              <div class="col-span-4">
                <label class="block text-[10px] text-[#64748B]">Realisasi</label>
                <input v-model.number="item.realisasi" type="number" step="0.1" min="0" class="w-full px-2 py-1 rounded border border-slate-200 bg-white" />
              </div>
            </div>
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" @click="showProductsModal = false" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#003D79] text-white font-semibold">Simpan Produk</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Tambah Aktivitas -->
    <div v-if="showActivityModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-5 space-y-4">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-[#0F172A]">Tambah Aktivitas Satker</h3>
          <button @click="showActivityModal = false" class="text-slate-400 hover:text-slate-700"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="submitNewActivity" class="space-y-3 text-[12px]">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold mb-1">Jenis Aktivitas</label>
              <select v-model="activityForm.jenisAktivitas" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="Kunjungan / Meeting">Kunjungan / Meeting</option>
                <option value="Presentasi Produk">Presentasi Produk</option>
                <option value="Follow Up Dokumen">Follow Up Dokumen</option>
                <option value="Akuisisi On-site">Akuisisi On-site</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">Tanggal</label>
              <input v-model="activityForm.tanggal" type="date" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            </div>
          </div>
          <div>
            <label class="block font-semibold mb-1">Hasil Pertemuan</label>
            <textarea v-model="activityForm.hasilPertemuan" required rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-200" placeholder="Ringkasan hasil pertemuan..."></textarea>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold mb-1">Next Action</label>
              <input v-model="activityForm.nextAction" required class="w-full px-3 py-2 rounded-lg border border-slate-200" placeholder="Tindak lanjut berikutnya..." />
            </div>
            <div>
              <label class="block font-semibold mb-1">Due Date</label>
              <input v-model="activityForm.dueDate" type="date" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            </div>
          </div>
          <label class="flex items-center gap-2 p-2.5 rounded-lg bg-blue-50/70 border border-blue-100 cursor-pointer">
            <input v-model="activityForm.isDeal" type="checkbox" class="rounded border-slate-300 text-[#003D79]" />
            <span class="text-[11px] font-semibold text-[#003D79]">
              Hasilnya Deal (otomatis ubah Payroll &amp; Tunkin satker ke Mandiri)
            </span>
          </label>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" @click="showActivityModal = false" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#003D79] text-white font-semibold">Simpan Aktivitas</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Fallback jika satker tidak ditemukan -->
  <div v-else class="bg-white rounded-[12px] border border-slate-200 p-8 text-center space-y-3">
    <p class="text-[15px] font-bold text-[#0F172A]">Satker tidak ditemukan</p>
    <p class="text-[12px] text-[#64748B]">Data satker dengan ID tersebut tidak tersedia atau telah dihapus.</p>
    <router-link
      to="/potensi/satker"
      class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[10px] bg-[#003D79] text-white text-[12px] font-semibold"
    >
      <ArrowLeft class="w-3.5 h-3.5" /> Kembali ke Daftar Satker
    </router-link>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { useRoute } from 'vue-router'
import { ArrowLeft, Pencil, Plus, X } from '@lucide/vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import StatusBadge from '@/components/StatusBadge.vue'

const route = useRoute()
const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()
const activeTab = ref('ringkasan')

const showSummaryModal = ref(false)
const showProductsModal = ref(false)
const showActivityModal = ref(false)

const summaryForm = reactive({
  picNama: '',
  picJabatan: '',
  picKontak: '',
  statusHubungan: 'Aktif & Kooperatif',
  targetClosing: '',
  status: 'On Progress',
  nextAction: '',
})

const editableProducts = ref([])

const activityForm = reactive({
  jenisAktivitas: 'Kunjungan / Meeting',
  tanggal: new Date().toISOString().slice(0, 10),
  hasilPertemuan: '',
  nextAction: '',
  dueDate: new Date().toISOString().slice(0, 10),
  isDeal: false,
})

const tabs = [
  { id: 'ringkasan', label: 'Ringkasan' },
  { id: 'produk', label: 'Produk & Potensi' },
  { id: 'aktivitas', label: 'Aktivitas & Follow Up' },
  { id: 'vendor', label: 'Vendor Terkait' },
]

const satker = computed(() => cbm.satkers.find((s) => s.id === Number(route.params.id)))

const eksistingMandiri = computed(() =>
  (satker.value?.payrollBank || 'Mandiri') === 'Mandiri' ? (Number(satker.value?.jumlahPersonel) || 0) : 0
)
const potensiPayrollVal = computed(() =>
  (satker.value?.payrollBank || 'Mandiri') === 'Mandiri' ? 0 : (Number(satker.value?.jumlahPersonel) || 0)
)

const productRows = computed(() => {
  const pers = satker.value?.jumlahPersonel || 500
  const exist = eksistingMandiri.value
  const pot = potensiPayrollVal.value
  if (satker.value?.produkPotensi?.length) {
    return satker.value.produkPotensi.map((row) => {
      if (row.produk === 'Payroll') return { ...row, existing: exist, potensiTambahan: pot }
      return row
    })
  }
  const scale = Math.max(0.3, pers / 1000)
  return [
    { produk: 'Payroll', existing: exist, potensiTambahan: pot, targetAkuisisi: pot, realisasi: exist, strategi: exist > 0 ? 'Retensi 100% Payroll' : 'Akuisisi Penuh (1 Suara)' },
    { produk: "Second Account / Livin'", existing: 0, potensiTambahan: pot, targetAkuisisi: pot, realisasi: 0, strategi: pot > 0 ? 'Akuisisi Second Account (Bank Lain)' : 'Sudah Payroll Mandiri' },
    { produk: 'KSM', existing: Math.round(35 * scale), potensiTambahan: Math.round(95 * scale), targetAkuisisi: Math.round(40 * scale), realisasi: Math.round(18 * scale), strategi: 'Cross-selling KSM' },
    { produk: 'KPR', existing: Math.round(12 * scale), potensiTambahan: Math.round(30 * scale), targetAkuisisi: Math.round(10 * scale), realisasi: Math.round(5 * scale), strategi: 'Program KPR Pegawai' },
    { produk: 'KKB', existing: Math.round(6 * scale), potensiTambahan: Math.round(20 * scale), targetAkuisisi: Math.round(8 * scale), realisasi: Math.round(3 * scale), strategi: 'Promo Dealer Mitra' },
    { produk: 'Kartu Kredit', existing: Math.round(20 * scale), potensiTambahan: Math.round(50 * scale), targetAkuisisi: Math.round(20 * scale), realisasi: Math.round(9 * scale), strategi: 'Penawaran Kolektif' },
    { produk: 'DPK', existing: Number((3.5 * scale).toFixed(1)), potensiTambahan: satker.value?.estimasiDpkMiliar || Number((5.0 * scale).toFixed(1)), targetAkuisisi: Number((4.5 * scale).toFixed(1)), realisasi: Number((2.1 * scale).toFixed(1)), strategi: 'Giro & Deposito Satker' },
  ]
})

function openEditSummary() {
  if (!satker.value) return
  summaryForm.picNama = satker.value.picSatker?.nama || ''
  summaryForm.picJabatan = satker.value.picSatker?.jabatan || ''
  summaryForm.picKontak = satker.value.picSatker?.nomorKontak || ''
  summaryForm.statusHubungan = satker.value.picSatker?.statusHubungan || 'Belum Ada PIC'
  summaryForm.targetClosing = satker.value.targetClosing || ''
  summaryForm.status = satker.value.status || 'On Progress'
  summaryForm.nextAction = satker.value.nextAction || ''
  showSummaryModal.value = true
}

function submitSummaryEdit() {
  cbm.updateSatker(
    satker.value.id,
    {
      status: summaryForm.status,
      targetClosing: summaryForm.targetClosing,
      nextAction: summaryForm.nextAction,
      picSatker: {
        nama: summaryForm.picNama || null,
        jabatan: summaryForm.picJabatan || null,
        nomorKontak: summaryForm.picKontak || null,
        statusHubungan: summaryForm.statusHubungan,
      },
    },
    auth.user?.name
  )
  ui.notify('Data PIC & Next Action satker diperbarui')
  showSummaryModal.value = false
}

function openEditProducts() {
  editableProducts.value = JSON.parse(JSON.stringify(productRows.value))
  showProductsModal.value = true
}

function submitProductsEdit() {
  cbm.updateSatker(
    satker.value.id,
    { produkPotensi: editableProducts.value },
    auth.user?.name
  )
  ui.notify('Target & realisasi produk satker diperbarui')
  showProductsModal.value = false
}

function submitNewActivity() {
  cbm.addActivity(
    {
      tanggal: activityForm.tanggal,
      jenisAktivitas: activityForm.jenisAktivitas,
      targetNama: satker.value.namaSatker,
      picMandiriId: auth.user?.id || satker.value.picMandiriId,
      picMandiriName: auth.user?.name || satker.value.picMandiriName,
      hasilPertemuan: activityForm.hasilPertemuan,
      nextAction: activityForm.nextAction,
      dueDate: activityForm.dueDate,
      status: activityForm.isDeal ? 'Deal' : 'On Progress',
      isDeal: activityForm.isDeal,
    },
    auth.user?.name
  )
  ui.notify(activityForm.isDeal ? 'Deal tercatat! Payroll & Tunkin satker otomatis ke Mandiri' : 'Aktivitas baru berhasil ditambahkan')
  showActivityModal.value = false
  activityForm.hasilPertemuan = ''
  activityForm.nextAction = ''
  activityForm.isDeal = false
}

const satkerActivities = computed(() =>
  cbm.activities.filter((a) => a.targetNama === satker.value?.namaSatker)
)

const relatedVendors = computed(() =>
  cbm.vendors.filter((v) => v.satkerId === satker.value?.id)
)

function formatNum(v) {
  return Number(v || 0).toLocaleString('id-ID')
}

function formatProd(val, name) {
  return name === 'DPK' ? `Rp ${val} M` : formatNum(val)
}
</script>
