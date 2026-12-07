<template>
  <div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="text-[18px] font-bold text-[#0F172A]">Data Potensi — Area Bisnis</h2>
        <p class="text-[12px] text-[#64748B]">Pemetaan peluang komersial sekitar KC Cilangkap (Perkantoran, RS, Klinik, Sekolah, Kampus, UMKM).</p>
      </div>
      <div class="flex items-center gap-2">
        <div class="inline-flex rounded-[10px] border border-slate-200 bg-white p-0.5 text-[12px] font-semibold">
          <button
            @click="viewMode = 'table'"
            class="px-3 py-1.5 rounded-[8px] transition"
            :class="viewMode === 'table' ? 'bg-[#003D79] text-white' : 'text-[#64748B]'"
          >
            Table View
          </button>
          <button
            @click="viewMode = 'map'"
            class="px-3 py-1.5 rounded-[8px] transition"
            :class="viewMode === 'map' ? 'bg-[#003D79] text-white' : 'text-[#64748B]'"
          >
            Map View
          </button>
        </div>
        <button
          @click="showAddModal = true"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] bg-[#003D79] hover:bg-[#0055D4] text-white text-[12px] font-semibold"
        >
          <Plus class="w-3.5 h-3.5" /> Tambah Usaha
        </button>
      </div>
    </div>

    <!-- 4 Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Total Usaha Teridentifikasi</p>
        <p class="text-2xl font-bold text-[#0F172A] mt-1">{{ cbm.businessAreas.length }}</p>
      </div>
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Existing Nasabah Mandiri</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1">{{ countByStatus('Existing Nasabah') }}</p>
      </div>
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Potensi Nasabah Baru</p>
        <p class="text-2xl font-bold text-amber-600 mt-1">{{ countByStatus('Potensi Baru') }}</p>
      </div>
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Dalam Proses Akuisisi</p>
        <p class="text-2xl font-bold text-[#0055D4] mt-1">{{ countByStatus('Dalam Proses') + countByStatus('Follow Up') }}</p>
      </div>
    </div>

    <!-- Table View -->
    <div v-if="viewMode === 'table'" class="bg-white rounded-[12px] border border-slate-200 p-4">
      <div class="flex flex-wrap gap-2.5 mb-4">
        <select v-model="kategoriFilter" class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px]">
          <option value="">Semua Kategori</option>
          <option v-for="k in categories" :key="k" :value="k">{{ k }}</option>
        </select>
        <input v-model="search" type="text" placeholder="Cari usaha atau area..." class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px] w-64" />
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-[12px]">
          <thead>
            <tr class="border-b border-slate-200 text-[11px] font-semibold text-[#64748B] bg-slate-50">
              <th class="py-2.5 px-3">Nama Usaha</th>
              <th class="py-2.5 px-2">Kategori</th>
              <th class="py-2.5 px-2">Area</th>
              <th class="py-2.5 px-2">Potensi Produk</th>
              <th class="py-2.5 px-2">PIC Mandiri</th>
              <th class="py-2.5 px-2">Prioritas</th>
              <th class="py-2.5 px-2">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="b in filteredAreas" :key="b.id" class="hover:bg-slate-50">
              <td class="py-2.5 px-3 font-semibold text-[#0F172A]">
                <span>{{ b.namaUsaha }}</span>
                <span v-if="b.isNew" class="ml-1.5 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold">NEW</span>
              </td>
              <td class="py-2.5 px-2"><span class="px-2 py-0.5 rounded bg-slate-100 text-[11px] font-semibold">{{ b.kategori }}</span></td>
              <td class="py-2.5 px-2 text-[#64748B]">{{ b.area }}</td>
              <td class="py-2.5 px-2 text-[#64748B]">{{ b.potensiProduk }}</td>
              <td class="py-2.5 px-2">{{ b.picMandiriName }}</td>
              <td class="py-2.5 px-2"><StatusBadge :status="b.prioritas" /></td>
              <td class="py-2.5 px-2"><StatusBadge :status="b.status" /></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Map View (Leaflet.js — Commercial Area Only) -->
    <div v-else class="bg-white rounded-[12px] border border-slate-200 p-4 space-y-3">
      <div class="flex items-center justify-between text-[12px]">
        <p class="font-semibold text-[#0F172A]">Peta Sebaran Area Bisnis Komersial (Sekitar KC Cilangkap)</p>
        <p class="text-[11px] text-[#64748B]">Hanya menampilkan lokasi usaha komersial yang disetujui.</p>
      </div>
      <div ref="mapContainer" class="w-full h-[420px] rounded-[10px] border border-slate-200 z-0"></div>
    </div>

    <!-- Add Business Area Modal -->
    <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-md p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold">Tambah Area Bisnis</h3>
          <button @click="showAddModal = false"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="submitArea" class="space-y-3">
          <input v-model="bForm.namaUsaha" required placeholder="Nama Usaha / Institusi Komersial" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          <div class="grid grid-cols-2 gap-2">
            <select v-model="bForm.kategori" class="px-3 py-2 rounded-lg border border-slate-200">
              <option v-for="k in categories" :key="k" :value="k">{{ k }}</option>
            </select>
            <select v-model="bForm.prioritas" class="px-3 py-2 rounded-lg border border-slate-200">
              <option value="High">High</option>
              <option value="Medium">Medium</option>
              <option value="Low">Low</option>
            </select>
          </div>
          <input v-model="bForm.area" required placeholder="Alamat / Area" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          <input v-model="bForm.potensiProduk" required placeholder="Potensi Produk (QRIS, EDC, Payroll...)" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          <div class="flex justify-end gap-2">
            <button type="button" @click="showAddModal = false" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#003D79] text-white font-semibold">Simpan</button>
          </div>
        </form>
      </div>
    </div>
        <!-- Import Summary Modal -->
    <div v-if="importSummary" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-md p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-[#003D79]">Hasil Import Excel</h3>
          <button @click="importSummary = null"><X class="w-4 h-4" /></button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch, nextTick } from 'vue'
import L from 'leaflet'
import { Plus, X } from '@lucide/vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import StatusBadge from '@/components/StatusBadge.vue'

const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()

const categories = ['Horeka', 'Perkantoran', 'Rumah Sakit', 'Klinik', 'Sekolah', 'Kampus', 'UMKM']
const viewMode = ref('table')
const kategoriFilter = ref('')
const search = ref('')
const showAddModal = ref(false)
const mapContainer = ref(null)
let mapInstance = null

const bForm = reactive({
  namaUsaha: '', kategori: 'Horeka', area: 'Jl. Raya Cilangkap',
  potensiProduk: '', prioritas: 'Medium', status: 'Potensi Baru',
  picMandiriName: auth.user?.name || 'Sari Rahmawati',
  lat: -6.318, lng: 106.902,
})

const filteredAreas = computed(() =>
  cbm.businessAreas.filter((b) => {
    if (kategoriFilter.value && b.kategori !== kategoriFilter.value) return false
    if (search.value) {
      const q = search.value.toLowerCase()
      if (!b.namaUsaha.toLowerCase().includes(q) && !b.area.toLowerCase().includes(q)) return false
    }
    return true
  })
)

function countByStatus(st) {
  return cbm.businessAreas.filter((b) => b.status === st).length
}

function submitArea() {
  cbm.addBusinessArea({ ...bForm }, auth.user?.name)
  ui.notify('Area bisnis baru berhasil ditambahkan')
  showAddModal.value = false
  bForm.namaUsaha = ''
  bForm.potensiProduk = ''
}

watch(viewMode, async (mode) => {
  if (mode === 'map') {
    await nextTick()
    if (!mapContainer.value) return
    if (mapInstance) mapInstance.remove()
    mapInstance = L.map(mapContainer.value).setView([-6.316, 106.901], 14)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap',
    }).addTo(mapInstance)

    filteredAreas.value.forEach((b) => {
      if (b.lat && b.lng) {
        const color = b.status === 'Existing Nasabah' ? '#10B981' : b.status === 'Dalam Proses' ? '#0055D4' : '#F59E0B'
        L.circleMarker([b.lat, b.lng], {
          radius: 8,
          fillColor: color,
          color: '#ffffff',
          weight: 2,
          fillOpacity: 0.9,
        })
          .bindPopup(`<b>${b.namaUsaha}</b><br/>${b.kategori} • ${b.status}<br/><small>${b.potensiProduk}</small>`)
          .addTo(mapInstance)
      }
    })
  }
})
</script>
