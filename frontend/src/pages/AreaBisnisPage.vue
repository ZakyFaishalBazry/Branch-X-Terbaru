<template>
  <div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="text-[18px] font-bold text-[#0F172A]">Data Potensi — Area Bisnis</h2>
        <p class="text-[12px] text-[#64748B]">Pemetaan peluang komersial sekitar KC Cilangkap (Perkantoran, RS, Klinik, Sekolah, Kampus, UMKM).</p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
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

    <!-- 1 Summary Card -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Total Usaha Teridentifikasi</p>
        <p class="text-2xl font-bold text-[#0F172A] mt-1">{{ cbm.businessAreas.length }}</p>
      </div>
    </div>

    <!-- Table View -->
    <div v-if="viewMode === 'table'" class="bg-white rounded-[12px] border border-slate-200 p-4">
      <div class="flex flex-wrap items-center gap-2.5 mb-4">
        <select v-model="kategoriFilter" class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px]">
          <option value="">Semua Kategori</option>
          <option v-for="k in categories" :key="k" :value="k">{{ k }}</option>
        </select>
        <input v-model="search" type="text" placeholder="Cari usaha atau area..." class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px] w-full sm:w-64 min-w-0" />
        <label
          :disabled="isImporting"
          class="cursor-pointer inline-flex items-center gap-1 px-2.5 py-2 rounded-[10px] border border-slate-200 bg-white hover:bg-slate-50 text-[11px] font-semibold text-[#0F172A] transition"
        >
          <Upload class="w-3 h-3 text-[#003D79]" />
          <span v-if="isImporting" class="animate-pulse">Impor...</span>
          <span v-else>Import</span>
          <input type="file" accept=".xlsx,.xls,.csv" class="hidden" @change="handleImport" />
        </label>
        <button
          :disabled="isExporting"
          @click="handleExport"
          class="inline-flex items-center gap-1 px-2.5 py-2 rounded-[10px] border border-slate-200 bg-white hover:bg-slate-50 text-[11px] font-semibold text-[#0F172A] transition"
        >
          <Download class="w-3 h-3 text-[#003D79]" />
          <span v-if="isExporting" class="animate-pulse">Ekspor...</span>
          <span v-else>Export</span>
        </button>
        <button
          @click="downloadTemplate"
          class="inline-flex items-center gap-1 px-2.5 py-2 rounded-[10px] border border-slate-200 bg-white hover:bg-slate-50 text-[11px] font-semibold text-[#0F172A] transition"
        >
          <Download class="w-3 h-3 text-[#003D79]" />
          Template
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-[12px]">
          <thead>
            <tr class="border-b border-slate-200 text-[11px] font-semibold text-[#64748B] bg-slate-50">
              <th class="py-2.5 px-3 cursor-pointer hover:bg-slate-100" @click="sortData('namaUsaha')">
                Nama Usaha <span class="ml-1">{{ sortBy === 'namaUsaha' ? (sortDesc ? '▼' : '▲') : '' }}</span>
              </th>
              <th class="py-2.5 px-2 cursor-pointer hover:bg-slate-100" @click="sortData('kategori')">
                Kategori <span class="ml-1">{{ sortBy === 'kategori' ? (sortDesc ? '▼' : '▲') : '' }}</span>
              </th>
              <th class="py-2.5 px-2 cursor-pointer hover:bg-slate-100" @click="sortData('area')">
                Area <span class="ml-1">{{ sortBy === 'area' ? (sortDesc ? '▼' : '▲') : '' }}</span>
              </th>
              <th class="py-2.5 px-2 cursor-pointer hover:bg-slate-100" @click="sortData('potensiProduk')">
                Potensi Produk <span class="ml-1">{{ sortBy === 'potensiProduk' ? (sortDesc ? '▼' : '▲') : '' }}</span>
              </th>
              <th class="py-2.5 px-2">PIC Mandiri</th>
              <th class="py-2.5 px-3 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-if="paginatedAreas.length === 0">
              <td colspan="6" class="py-8 text-center text-[#64748B]">
                Tidak ada data area bisnis yang sesuai filter.
              </td>
            </tr>
            <tr
              v-for="b in paginatedAreas"
              :key="b.id"
              class="hover:bg-slate-50 cursor-pointer"
              @click="selectedArea = b"
            >
              <td class="py-2.5 px-3 font-semibold text-[#0F172A]">
                <span>{{ b.namaUsaha }}</span>
                <span v-if="b.isNew" class="ml-1.5 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold">NEW</span>
              </td>
              <td class="py-2.5 px-2"><span class="px-2 py-0.5 rounded bg-slate-100 text-[11px] font-semibold">{{ b.kategori }}</span></td>
              <td class="py-2.5 px-2 text-[#64748B]">{{ b.area }}</td>
              <td class="py-2.5 px-2 text-[#64748B]">{{ b.potensiProduk }}</td>
              <td class="py-2.5 px-2">{{ b.picMandiriName }}</td>
              <td class="py-2.5 px-3 text-center">
                <div class="inline-flex items-center gap-1">
                  <router-link
                    :to="`/potensi/area-bisnis/${b.id}`"
                    @click.stop
                    class="px-2 py-1 rounded bg-slate-100 hover:bg-[#0055D4] hover:text-white text-[#003D79] text-[10px] font-semibold transition"
                  >
                    Detail
                  </router-link>
                  <button
                    @click.stop="openEdit(b)"
                    class="px-2 py-1 rounded bg-[#003D79] text-white text-[10px] font-semibold hover:bg-[#0055D4]"
                  >
                    Edit
                  </button>
                  <button
                    @click.stop="deletingArea = b"
                    title="Hapus area bisnis"
                    class="inline-flex items-center gap-1 px-2 py-1 rounded border border-red-200 bg-red-50 text-red-600 text-[10px] font-semibold hover:bg-red-100"
                  >
                    <Trash2 class="w-3 h-3" />
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="sortedAreas.length > 0" class="flex flex-wrap items-center justify-between gap-2 pt-4 mt-3 border-t border-slate-100 text-[11px]">
        <p class="text-[#64748B]">
          Halaman <strong>{{ currentPage }}</strong> dari <strong>{{ totalPages }}</strong>
          ({{ sortedAreas.length }} data)
        </p>
        <div class="flex items-center gap-1">
          <button :disabled="currentPage === 1" @click="setPage(currentPage - 1)" class="px-2.5 py-1.5 rounded-[8px] border border-slate-200 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed">←</button>
          <button
            v-for="p in totalPages"
            :key="p"
            @click="setPage(p)"
            class="w-7 h-7 rounded-[8px] flex items-center justify-center font-semibold"
            :class="currentPage === p ? 'bg-[#003D79] text-white' : 'bg-white hover:bg-slate-100 border border-slate-200 text-[#0F172A]'"
          >
            {{ p }}
          </button>
          <button :disabled="currentPage === totalPages" @click="setPage(currentPage + 1)" class="px-2.5 py-1.5 rounded-[8px] border border-slate-200 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed">→</button>
          <label class="ml-3 text-[#64748B]">Per halaman</label>
          <select v-model.number="pageSize" class="px-2 py-1 rounded-[8px] border border-slate-200 text-[11px] bg-white" @change="currentPage = 1">
            <option :value="5">5</option>
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Map View (Leaflet.js — Commercial Area Only) -->
    <div v-else class="bg-white rounded-[12px] border border-slate-200 p-4 space-y-3">
      <div class="flex flex-wrap items-center justify-between gap-2 text-[12px]">
        <div>
          <p class="font-semibold text-[#0F172A]">Peta Sebaran Area Bisnis Komersial (Sekitar KC Cilangkap)</p>
          <p class="text-[11px] text-[#64748B]">Klik pada peta untuk menetapkan koordinat titik baru.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-[10px]">
          <span v-for="k in categories" :key="k" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-50 border border-slate-200 text-[#334155]">
            <span class="w-2 h-2 rounded-full" :style="{ backgroundColor: categoryColors[k] }"></span>
            {{ k }}
          </span>
        </div>
      </div>
      <div ref="mapContainer" class="w-full h-[340px] sm:h-[420px] rounded-[10px] border border-slate-200 z-0"></div>
    </div>

    <!-- Add Business Area Modal -->
    <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-md max-h-[90vh] overflow-y-auto p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold">Tambah Area Bisnis</h3>
          <button @click="showAddModal = false"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="submitArea" class="space-y-3">
          <input v-model="bForm.namaUsaha" required placeholder="Nama Usaha / Institusi Komersial" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <select v-model="bForm.kategori" class="px-3 py-2 rounded-lg border border-slate-200">
              <option v-for="k in categories" :key="k" :value="k">{{ k }}</option>
            </select>
            <input v-model="bForm.picMandiriName" required placeholder="PIC Mandiri" class="px-3 py-2 rounded-lg border border-slate-200" />
          </div>
          <input v-model="bForm.area" required placeholder="Alamat / Area" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          <input v-model="bForm.potensiProduk" required placeholder="Potensi Produk (QRIS, EDC, Payroll...)" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span class="font-semibold text-[#0F172A] text-[11px] flex items-center gap-1">
                <MapPin class="w-3.5 h-3.5 text-[#003D79]" />
                Koordinat: <span class="font-mono text-[#0055D4]">{{ bForm.lat }}, {{ bForm.lng }}</span>
              </span>
              <button
                type="button"
                :disabled="isLocating"
                @click="useCurrentLocation(bForm)"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-semibold text-[#003D79] disabled:opacity-50"
              >
                <LocateFixed class="w-3 h-3" />
                {{ isLocating ? 'Mencari...' : 'Lokasi Saya (GPS)' }}
              </button>
            </div>
            <div class="flex gap-1.5">
              <input
                v-model="coordPasteAdd"
                @paste="onCoordPaste($event, bForm, 'add')"
                @keydown.enter.prevent="applyCoordPaste(coordPasteAdd, bForm, 'add', false)"
                type="text"
                placeholder="Paste -6.318, 106.902 atau link Google Maps..."
                class="flex-1 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[11px]"
              />
              <button
                type="button"
                @click="applyCoordPaste(coordPasteAdd, bForm, 'add', false)"
                class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-[11px] font-semibold text-[#0F172A]"
              >
                Terapkan
              </button>
            </div>
            <details class="text-[11px] text-[#64748B]">
              <summary class="cursor-pointer select-none hover:text-[#0F172A]">Edit koordinat manual</summary>
              <div class="grid grid-cols-2 gap-2 mt-2">
                <div>
                  <label class="block font-semibold mb-1 text-[#64748B]">Latitude</label>
                  <input v-model.number="bForm.lat" type="number" step="0.000001" placeholder="-6.318" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[#0F172A]" />
                </div>
                <div>
                  <label class="block font-semibold mb-1 text-[#64748B]">Longitude</label>
                  <input v-model.number="bForm.lng" type="number" step="0.000001" placeholder="106.902" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[#0F172A]" />
                </div>
              </div>
            </details>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" @click="showAddModal = false" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#003D79] text-white font-semibold">Simpan</button>
          </div>
        </form>
      </div>
    </div>
    <!-- Detail Drawer -->
    <div v-if="selectedArea" class="fixed inset-0 z-50 flex justify-end bg-slate-900/30" @click.self="selectedArea = null">
      <div class="w-full max-w-md bg-white h-full shadow-2xl border-l border-slate-200 flex flex-col">
        <div class="px-5 py-4 bg-[#00254D] text-white flex items-center justify-between">
          <div>
            <p class="text-[11px] text-sky-200">{{ selectedArea.kategori }}</p>
            <h3 class="text-[15px] font-bold">{{ selectedArea.namaUsaha }}</h3>
          </div>
          <button @click="selectedArea = null"><X class="w-4 h-4" /></button>
        </div>
        <div class="flex-1 overflow-y-auto p-5 space-y-3 text-[12px]">
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
            <p class="font-bold text-[#0F172A]">Informasi Lokasi &amp; Area</p>
            <p>Alamat / Area: <b>{{ selectedArea.area }}</b></p>
            <p>Koordinat: <b>{{ selectedArea.lat || '-' }}, {{ selectedArea.lng || '-' }}</b></p>
          </div>
          <div class="p-3 rounded-lg border border-slate-200 space-y-1">
            <p class="font-bold text-[#0F172A]">Potensi Produk &amp; PIC</p>
            <p>Potensi Produk: <b>{{ selectedArea.potensiProduk }}</b></p>
            <p>PIC Mandiri: <b class="text-[#0055D4]">{{ selectedArea.picMandiriName }}</b></p>
          </div>
        </div>
        <div class="p-4 border-t border-slate-200 flex items-center justify-between gap-2">
          <button @click="deletingArea = selectedArea" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-600 text-[12px] font-semibold">
            <Trash2 class="w-3.5 h-3.5" /> Hapus
          </button>
          <div class="flex items-center gap-2">
            <button @click="() => { const target = selectedArea; selectedArea = null; openEdit(target) }" class="px-4 py-2 rounded-lg bg-[#003D79] hover:bg-[#0055D4] text-white text-[12px] font-semibold">Edit Data</button>
            <button @click="selectedArea = null" class="px-3.5 py-2 rounded-lg border border-slate-200 text-[12px] font-semibold">Tutup</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Business Area Modal -->
    <div v-if="editingArea" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-md max-h-[90vh] overflow-y-auto p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold">Edit Area Bisnis</h3>
          <button @click="editingArea = null"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="updateArea" class="space-y-3">
          <div>
            <label class="block font-semibold mb-1 text-[#64748B] text-[11px]">Nama Usaha / Institusi</label>
            <input v-model="editForm.namaUsaha" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <div>
              <label class="block font-semibold mb-1 text-[#64748B] text-[11px]">Kategori</label>
              <select v-model="editForm.kategori" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option v-for="k in categories" :key="k" :value="k">{{ k }}</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1 text-[#64748B] text-[11px]">PIC Mandiri</label>
              <input v-model="editForm.picMandiriName" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            </div>
          </div>
          <div>
            <label class="block font-semibold mb-1 text-[#64748B] text-[11px]">Alamat / Area</label>
            <input v-model="editForm.area" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          </div>
          <div>
            <label class="block font-semibold mb-1 text-[#64748B] text-[11px]">Potensi Produk</label>
            <input v-model="editForm.potensiProduk" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          </div>
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span class="font-semibold text-[#0F172A] text-[11px] flex items-center gap-1">
                <MapPin class="w-3.5 h-3.5 text-[#003D79]" />
                Koordinat: <span class="font-mono text-[#0055D4]">{{ editForm.lat }}, {{ editForm.lng }}</span>
              </span>
              <button
                type="button"
                :disabled="isLocating"
                @click="useCurrentLocation(editForm)"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-white border border-slate-200 hover:bg-slate-100 text-[11px] font-semibold text-[#003D79] disabled:opacity-50"
              >
                <LocateFixed class="w-3 h-3" />
                {{ isLocating ? 'Mencari...' : 'Lokasi Saya (GPS)' }}
              </button>
            </div>
            <div class="flex gap-1.5">
              <input
                v-model="coordPasteEdit"
                @paste="onCoordPaste($event, editForm, 'edit')"
                @keydown.enter.prevent="applyCoordPaste(coordPasteEdit, editForm, 'edit', false)"
                type="text"
                placeholder="Paste -6.318, 106.902 atau link Google Maps..."
                class="flex-1 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[11px]"
              />
              <button
                type="button"
                @click="applyCoordPaste(coordPasteEdit, editForm, 'edit', false)"
                class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-[11px] font-semibold text-[#0F172A]"
              >
                Terapkan
              </button>
            </div>
            <details class="text-[11px] text-[#64748B]">
              <summary class="cursor-pointer select-none hover:text-[#0F172A]">Edit koordinat manual</summary>
              <div class="grid grid-cols-2 gap-2 mt-2">
                <div>
                  <label class="block font-semibold mb-1 text-[#64748B]">Latitude</label>
                  <input v-model.number="editForm.lat" type="number" step="0.000001" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[#0F172A]" />
                </div>
                <div>
                  <label class="block font-semibold mb-1 text-[#64748B]">Longitude</label>
                  <input v-model.number="editForm.lng" type="number" step="0.000001" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-[#0F172A]" />
                </div>
              </div>
            </details>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" @click="editingArea = null" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#003D79] hover:bg-[#0055D4] text-white font-semibold">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>


    <!-- Delete Confirmation Modal -->
    <div v-if="deletingArea" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-sm max-h-[90vh] overflow-y-auto p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-red-600">Hapus Area Bisnis</h3>
          <button @click="deletingArea = null"><X class="w-4 h-4" /></button>
        </div>
        <p class="text-[#334155]">
          Apakah Anda yakin ingin menghapus <strong>{{ deletingArea.namaUsaha }}</strong> ({{ deletingArea.kategori }})? Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="flex justify-end gap-2 pt-1">
          <button type="button" @click="deletingArea = null" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
          <button type="button" @click="confirmDelete" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold">Ya, Hapus</button>
        </div>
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
            <p class="text-2xl font-bold text-[#003D79]">{{ importSummary.updated || 0 }}</p>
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
  </div>
</template>

<script setup>
import { ref, reactive, computed, watch, nextTick, onBeforeUnmount } from 'vue'
import L from 'leaflet'
import { Plus, X, Upload, Download, LocateFixed, MapPin, Trash2 } from '@lucide/vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import { exportToExcel, parseExcelOrCsv } from '@/utils/exportHelpers'

const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()

const categories = ['Horeka', 'Perkantoran', 'Rumah Sakit', 'Klinik', 'Sekolah', 'Kampus', 'UMKM']
const categoryColors = {
  Horeka: '#F59E0B',
  Perkantoran: '#3B82F6',
  'Rumah Sakit': '#EF4444',
  Klinik: '#EC4899',
  Sekolah: '#8B5CF6',
  Kampus: '#06B6D4',
  UMKM: '#10B981',
}
const viewMode = ref('table')
const kategoriFilter = ref('')
const search = ref('')
const showAddModal = ref(false)
const mapContainer = ref(null)
let mapInstance = null
let mapResizeObserver = null
const isImporting = ref(false)
const isExporting = ref(false)
const importSummary = ref(null)
const selectedArea = ref(null)
const editingArea = ref(null)
const deletingArea = ref(null)
const editForm = reactive({})
const currentPage = ref(1)
const pageSize = ref(10)
const sortBy = ref('namaUsaha')
const sortDesc = ref(false)
const isLocating = ref(false)
const coordPasteAdd = ref('')
const coordPasteEdit = ref('')

const bForm = reactive({
  namaUsaha: '', kategori: 'Horeka', area: 'Jl. Raya Cilangkap',
  potensiProduk: '', picMandiriName: auth.user?.name || 'Sari Rahmawati',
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

const sortedAreas = computed(() => {
  return [...filteredAreas.value].sort((a, b) => {
    let va = a[sortBy.value]
    let vb = b[sortBy.value]
    if (typeof va === 'string') va = va.toLowerCase()
    if (typeof vb === 'string') vb = vb.toLowerCase()
    if (va < vb) return sortDesc.value ? 1 : -1
    if (va > vb) return sortDesc.value ? -1 : 1
    return 0
  })
})

const totalPages = computed(() => Math.max(1, Math.ceil(sortedAreas.value.length / pageSize.value)))

const paginatedAreas = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value
  return sortedAreas.value.slice(start, start + pageSize.value)
})

function submitArea() {
  cbm.addBusinessArea({ ...bForm }, auth.user?.name)
  ui.notify('Area bisnis baru berhasil ditambahkan')
  showAddModal.value = false
  bForm.namaUsaha = ''
  bForm.potensiProduk = ''
  bForm.lat = -6.318
  bForm.lng = 106.902
  coordPasteAdd.value = ''
}

function extractCoordsFromText(raw) {
  const text = String(raw || '').trim()
  if (!text) return null
  const patterns = [
    /@(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/,
    /[?&](?:q|ll|query)=(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/,
    /!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/,
    /(-?\d+\.\d+)\s*[,\s]\s*(-?\d+\.\d+)/,
  ]
  for (const regex of patterns) {
    const match = text.match(regex)
    if (match) {
      const lat = Number(match[1])
      const lng = Number(match[2])
      if (Number.isFinite(lat) && Number.isFinite(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
        return { lat: Number(lat.toFixed(6)), lng: Number(lng.toFixed(6)) }
      }
    }
  }
  return null
}

function applyCoordPaste(raw, targetForm, mode, silentIfInvalid = false) {
  const parsed = extractCoordsFromText(raw)
  if (!parsed) {
    if (!silentIfInvalid && String(raw || '').trim()) {
      ui.notify('Format koordinat tidak dikenali. Contoh: -6.318, 106.902 atau link Google Maps', 'error')
    }
    return false
  }
  targetForm.lat = parsed.lat
  targetForm.lng = parsed.lng
  if (mode === 'add') coordPasteAdd.value = ''
  if (mode === 'edit') coordPasteEdit.value = ''
  ui.notify(`Koordinat diterapkan: ${parsed.lat}, ${parsed.lng}`)
  return true
}

function onCoordPaste(e, targetForm, mode) {
  const pasted = e.clipboardData?.getData('text') || ''
  if (pasted && extractCoordsFromText(pasted)) {
    e.preventDefault()
    applyCoordPaste(pasted, targetForm, mode, true)
  }
}

function useCurrentLocation(targetForm) {
  if (!('geolocation' in navigator)) {
    ui.notify('Browser tidak mendukung fitur lokasi GPS', 'error')
    return
  }
  isLocating.value = true
  navigator.geolocation.getCurrentPosition(
    (pos) => {
      targetForm.lat = Number(pos.coords.latitude.toFixed(6))
      targetForm.lng = Number(pos.coords.longitude.toFixed(6))
      ui.notify(`Lokasi GPS berhasil diambil: ${targetForm.lat}, ${targetForm.lng}`)
      isLocating.value = false
    },
    (err) => {
      const msg =
        err.code === 1
          ? 'Izin lokasi GPS ditolak oleh browser'
          : err.code === 3
            ? 'Waktu pengambilan lokasi GPS habis'
            : 'Lokasi GPS tidak tersedia'
      ui.notify(msg, 'error')
      isLocating.value = false
    },
    { enableHighAccuracy: true, timeout: 10000 }
  )
}

function handleExport() {
  const rows = filteredAreas.value.map((b) => ({
    'Nama Usaha': b.namaUsaha,
    Kategori: b.kategori,
    Area: b.area,
    'Potensi Produk': b.potensiProduk,
    'PIC Mandiri': b.picMandiriName,
    Lat: b.lat || '',
    Lng: b.lng || '',
  }))

  isExporting.value = true
  const today = new Date().toISOString().slice(0, 10)
  exportToExcel(rows, 'Area Bisnis', `Export_AreaBisnis_${today}`)
  ui.notify(`Diexport ${rows.length} data area bisnis ke Excel`)
  isExporting.value = false
}

function downloadTemplate() {
  const template = [
    {
      'Nama Usaha': 'Contoh Usaha Komersial',
      Kategori: 'Horeka',
      Area: 'Jl. Raya Cilangkap No. 123',
      'Potensi Produk': 'QRIS, EDC, Payroll',
      'PIC Mandiri': 'Rizky Maulana',
      Lat: -6.318,
      Lng: 106.902,
    },
  ]
  exportToExcel(template, 'Template Area Bisnis', 'Template_Import_AreaBisnis')
  ui.notify('Template import Excel berhasil diunduh')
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
      const nama = pick(row, ['Nama Usaha', 'namaUsaha', 'Nama', 'Usaha', 'NAMA_USAHA'])
      if (!nama) {
        skipped++
        continue
      }

      const kategoriRaw = pick(row, ['Kategori', 'kategori'])
      let kategori = 'Horeka'
      if (kategoriRaw && categories.includes(String(kategoriRaw).trim())) {
        kategori = String(kategoriRaw).trim()
      }

      const area = pick(row, ['Area', 'area', 'Alamat', 'alamat']) || '-'
      const potensiProduk = pick(row, ['Potensi Produk', 'potensiProduk', 'Produk']) || '-'
      const picMandiriName = pick(row, ['PIC Mandiri', 'picMandiriName', 'PIC']) || auth.user?.name || '-'

      const latRaw = pick(row, ['Lat', 'latitude', 'Latitude'])
      const lngRaw = pick(row, ['Lng', 'longitude', 'Longitude'])
      const lat = latRaw !== null ? Number(latRaw) || -6.318 : -6.318
      const lng = lngRaw !== null ? Number(lngRaw) || 106.902 : 106.902

      const namaStr = String(nama).trim()
      const payload = {
        namaUsaha: namaStr,
        kategori,
        area: String(area).trim(),
        potensiProduk: String(potensiProduk).trim(),
        picMandiriName: String(picMandiriName).trim(),
        lat,
        lng,
      }

      const existing = cbm.businessAreas.find((b) => b.namaUsaha.toLowerCase() === namaStr.toLowerCase())
      if (existing) {
        cbm.updateBusinessArea(existing.id, payload, userName)
        updated++
      } else {
        cbm.addBusinessArea(payload, userName)
        added++
      }
    }

    importSummary.value = { added, updated, skipped }
  } catch (err) {
    ui.notify('Gagal mengimpor file: ' + err.message, 'error')
  } finally {
    isImporting.value = false
    e.target.value = ''
  }
}

function sortData(field) {
  if (sortBy.value === field) {
    sortDesc.value = !sortDesc.value
  } else {
    sortBy.value = field
    sortDesc.value = false
  }
}

function openEdit(area) {
  editingArea.value = area.id
  coordPasteEdit.value = ''
  editForm.namaUsaha = area.namaUsaha
  editForm.kategori = area.kategori
  editForm.area = area.area
  editForm.potensiProduk = area.potensiProduk
  editForm.picMandiriName = area.picMandiriName
  editForm.lat = area.lat
  editForm.lng = area.lng
}

function updateArea() {
  if (!editingArea.value) return
  cbm.updateBusinessArea(editingArea.value, { ...editForm }, auth.user?.name)
  ui.notify('Area bisnis berhasil diperbarui')
  editingArea.value = null
  Object.assign(editForm, {})
}

function confirmDelete() {
  if (!deletingArea.value) return
  const target = deletingArea.value
  cbm.deleteBusinessArea(target.id, auth.user?.name)
  if (selectedArea.value?.id === target.id) selectedArea.value = null
  if (editingArea.value === target.id) editingArea.value = null
  deletingArea.value = null
  if (currentPage.value > totalPages.value) {
    currentPage.value = Math.max(1, totalPages.value)
  }
  ui.notify(`Area bisnis "${target.namaUsaha}" berhasil dihapus`)
}

function setPage(page) {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

watch([kategoriFilter, search], () => {
  currentPage.value = 1
})

watch(viewMode, async (mode) => {
  if (mapResizeObserver) {
    mapResizeObserver.disconnect()
    mapResizeObserver = null
  }
  if (mode === 'map') {
    await nextTick()
    if (!mapContainer.value) return
    if (mapInstance) mapInstance.remove()
    mapInstance = L.map(mapContainer.value).setView([-6.316, 106.901], 14)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap',
    }).addTo(mapInstance)

    if (typeof ResizeObserver !== 'undefined') {
      mapResizeObserver = new ResizeObserver(() => {
        mapInstance?.invalidateSize()
      })
      mapResizeObserver.observe(mapContainer.value)
    }

    mapInstance.on('click', (e) => {
      const { lat, lng } = e.latlng
      bForm.lat = Number(lat.toFixed(6))
      bForm.lng = Number(lng.toFixed(6))
      ui.notify(`Koordinat ditetapkan: ${bForm.lat}, ${bForm.lng}`)
    })

    filteredAreas.value.forEach((b) => {
      if (b.lat && b.lng) {
        const color = categoryColors[b.kategori] || '#6B7280'
        L.circleMarker([b.lat, b.lng], {
          radius: 8,
          fillColor: color,
          color: '#ffffff',
          weight: 2,
          fillOpacity: 0.9,
        })
          .bindPopup(`
            <b>${b.namaUsaha}</b><br/>
            Kategori: ${b.kategori}<br/>
            Area: ${b.area}<br/>
            Produk: ${b.potensiProduk}<br/>
            PIC: ${b.picMandiriName}<br/>
            Koordinat: ${b.lat}, ${b.lng}
          `)
          .addTo(mapInstance)
      }
    })
  } else if (mapInstance) {
    mapInstance.remove()
    mapInstance = null
  }
})

onBeforeUnmount(() => {
  if (mapResizeObserver) {
    mapResizeObserver.disconnect()
    mapResizeObserver = null
  }
  if (mapInstance) {
    mapInstance.remove()
    mapInstance = null
  }
})
</script>
