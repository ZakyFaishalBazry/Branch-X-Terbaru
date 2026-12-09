<template>
  <div class="space-y-5">
    <!-- Page Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="text-[18px] font-bold text-[#0F172A]">Data Potensi — Satker &amp; Payroll</h2>
        <p class="text-[12px] text-[#64748B]">Pemetaan satker, penetrasi payroll, dan peluang pengembangan bisnis.</p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <label
          v-if="auth.canImportExport"
          class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-2 rounded-[10px] border border-slate-200 bg-white hover:bg-slate-50 text-[12px] font-semibold text-[#0F172A] transition"
        >
          <Upload class="w-3.5 h-3.5 text-[#003D79]" />
          Import Excel
          <input type="file" accept=".xlsx,.xls,.csv" class="hidden" @change="handleImport" />
        </label>
        <button
          v-if="auth.canImportExport"
          @click="handleExport"
          class="inline-flex items-center gap-1.5 px-3 py-2 rounded-[10px] border border-slate-200 bg-white hover:bg-slate-50 text-[12px] font-semibold text-[#0F172A] transition"
        >
          <Download class="w-3.5 h-3.5 text-[#003D79]" />
          Export Data
        </button>
        <button
          @click="showAddModal = true"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[10px] bg-[#003D79] hover:bg-[#0055D4] text-white text-[12px] font-semibold transition"
        >
          <Plus class="w-3.5 h-3.5" />
          Tambah Satker
        </button>
      </div>
    </div>

    <!-- 4 Summary Cards -->
    <div
      class="grid grid-cols-1 sm:grid-cols-2 gap-4"
      :class="secondAccountCount > 0 ? 'lg:grid-cols-5' : 'lg:grid-cols-4'"
    >
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <div class="flex items-center justify-between">
          <p class="text-[11px] font-semibold text-[#64748B]">Total Satker</p>
          <span v-if="newSatkers.length > 0" class="px-1.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
            +{{ newSatkers.length }} New
          </span>
        </div>
        <p class="text-2xl font-bold text-[#0F172A] mt-1">{{ cbm.totalSatker }}</p>
        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden flex mt-2">
          <div
            v-for="inst in cbm.institutionSummaries"
            :key="'bar-' + inst.code"
            class="h-full"
            :class="inst.code === 'TNI_AL' ? 'bg-[#003D79]' : inst.code === 'TNI_AU' ? 'bg-[#0055D4]' : 'bg-[#FFCA08]'"
            :style="{ width: (cbm.totalSatker > 0 ? (inst.totalSatker / cbm.totalSatker) * 100 : 0) + '%' }"
            :title="`${inst.name}: ${inst.totalSatker} Satker`"
          ></div>
        </div>
        <p class="text-[10px] text-[#64748B] mt-1.5 truncate">
          AL: {{ cbm.institutionSummaries[0]?.totalSatker || 0 }} • AU: {{ cbm.institutionSummaries[1]?.totalSatker || 0 }} • Mabes: {{ cbm.institutionSummaries[2]?.totalSatker || 0 }}
        </p>
      </div>
      <div
        v-if="cbm.satkers.filter((s) => (s.secondAccountCount || 0) > 0).length > 0"
        class="bg-white rounded-[12px] border border-amber-200 p-4"
      >
        <div class="flex items-center justify-between">
          <p class="text-[11px] font-semibold text-amber-700">Second Account</p>
          <p class="text-[12px] font-bold text-amber-600">{{ cbm.satkers.filter((s) => (s.secondAccountCount || 0) > 0).length }} Satker</p>
        </div>
        <p class="text-[10px] text-amber-600 mt-1">
          {{ cbm.satkers.filter((s) => (s.secondAccountCount || 0) > 0).length }} satker masih memiliki potensi second account
        </p>
        <div class="w-full h-1.5 bg-amber-100 rounded-full overflow-hidden flex mt-2">
          <div
            class="h-full"
            :style="secondAccountWidth"
            :title="secondAccountTitle"
          ></div>
        </div>
      </div>
      <div class="bg-white rounded-[12px] border border-slate-200 p-4">
        <p class="text-[11px] font-semibold text-[#64748B]">Total Personel</p>
        <p class="text-2xl font-bold text-[#0F172A] mt-1">{{ formatNum(cbm.totalPersonel) }}</p>
      </div>
      <div
        @click="toggleMandiriFilter"
        class="cursor-pointer bg-white rounded-[12px] border p-4 transition"
        :class="filters.onlyMandiri ? 'border-[#0055D4] ring-2 ring-blue-100' : 'border-slate-200 hover:border-blue-300'"
      >
        <div class="flex items-center justify-between">
          <p class="text-[11px] font-semibold text-[#64748B]">Payroll di Mandiri</p>
          <span class="px-1.5 py-0.5 rounded bg-blue-50 text-[#003D79] text-[10px] font-bold">
            {{ mandiriSatkers.length }} Satker
          </span>
        </div>
        <p class="text-2xl font-bold text-[#0055D4] mt-1">{{ formatNum(cbm.existingPayroll) }}</p>
        <p class="text-[11px] text-[#64748B]">{{ cbm.payrollPenetrationPct }}% dari total personel</p>
        <p class="text-[10px] font-semibold text-[#0055D4] mt-1">
          {{ filters.onlyMandiri ? '✓ Filter aktif (klik untuk reset)' : 'Klik untuk lihat di tabel →' }}
        </p>
      </div>
      <div
        @click="toggleBankLainFilter"
        class="cursor-pointer bg-white rounded-[12px] border p-4 transition"
        :class="filters.onlyBankLain ? 'border-amber-500 ring-2 ring-amber-100' : 'border-slate-200 hover:border-amber-300'"
      >
        <div class="flex items-center justify-between">
          <p class="text-[11px] font-semibold text-[#64748B]">Potensi Second Account &amp; Payroll</p>
          <span class="px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] font-bold">
            {{ nonMandiriSatkers.length }} Satker
          </span>
        </div>
        <p class="text-2xl font-bold text-amber-600 mt-1">{{ formatNum(cbm.potensiPayrollBaru) }}</p>
        <p class="text-[10px] font-semibold text-[#0055D4] mt-1">
          {{ filters.onlyBankLain ? '✓ Filter aktif (klik untuk reset)' : 'Klik untuk lihat di tabel →' }}
        </p>
      </div>
    </div>

    <!-- 3 Institutional Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
        <div
          v-for="inst in cbm.institutionSummaries"
          :key="inst.code"
          @click="filters.institution = filters.institution === inst.code ? '' : inst.code"
          class="cursor-pointer bg-white rounded-xl border overflow-hidden shadow-xs transition"
          :class="filters.institution === inst.code ? 'border-[#0055D4] ring-2 ring-blue-100' : 'border-slate-200 hover:border-slate-300'"
        >
          <div
            class="px-4 py-3 text-white flex items-center justify-between gap-2 bg-gradient-to-r"
            :class="inst.code === 'TNI_AL' ? 'from-[#0284C7] to-[#0EA5E9]' : inst.code === 'TNI_AU' ? 'from-[#0D9488] to-[#14B8A6]' : 'from-[#0F172A] to-[#1E3A8A]'"
          >
            <div class="flex items-center gap-2 min-w-0">
              <span class="w-7 h-7 rounded-lg bg-white/90 flex items-center justify-center shrink-0 p-0.5">
                <img :src="institutionLogos[inst.code] || logoTni" :alt="inst.name" class="w-full h-full object-contain" />
              </span>
              <div class="min-w-0">
                <span class="text-[14px] font-bold block truncate">{{ inst.name }}</span>
                <p class="text-[11px] text-white/80">{{ formatNum(inst.totalPersonel) }} Personel</p>
              </div>
            </div>
            <span class="text-[11px] font-semibold bg-white/15 px-2 py-0.5 rounded-full shrink-0">{{ inst.totalSatker }} Satker</span>
          </div>
          <div class="p-4">
          <div>
            <div class="flex justify-between text-[11px] mb-1">
              <span class="text-[#64748B]">Payroll Mandiri</span>
              <span class="font-bold text-[#0F172A]">{{ inst.penetrasiPct }}%</span>
            </div>
            <div class="w-full h-2 rounded-full overflow-hidden" :class="inst.penetrasiPct === 0 ? 'bg-slate-200' : 'bg-slate-100'">
              <div
                class="h-full rounded-full"
                :class="inst.penetrasiPct >= 80 ? 'bg-emerald-500' : inst.penetrasiPct > 0 ? 'bg-[#0055D4]' : 'bg-slate-300'"
                :style="{ width: inst.penetrasiPct + '%' }"
              ></div>
            </div>
          </div>
          <div class="mt-2.5">
            <div class="flex justify-between text-[11px] mb-1">
              <span class="text-[#64748B]">Tunkin Mandiri</span>
              <span class="font-bold" :class="inst.tunkinPct === 0 ? 'text-slate-400' : 'text-[#0F172A]'">{{ inst.tunkinPct }}%</span>
            </div>
            <div class="w-full h-2 rounded-full overflow-hidden" :class="inst.tunkinPct === 0 ? 'bg-slate-200' : 'bg-slate-100'">
              <div
                class="h-full rounded-full"
                :class="inst.tunkinPct >= 80 ? 'bg-emerald-500' : inst.tunkinPct > 0 ? 'bg-[#FFCA08]' : 'bg-slate-300'"
                :style="{ width: inst.tunkinPct + '%' }"
              ></div>
            </div>
          </div>
          <p class="text-[11px] font-semibold text-[#0055D4] mt-2.5">{{ inst.strategyFocus }}</p>
          </div>
        </div>
    </div>

    <!-- Banner Satker Baru Masuk (New) -->
    <div
      v-if="newSatkers.length > 0"
      class="bg-emerald-50/80 border border-emerald-200 rounded-[12px] px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[12px]"
    >
      <div class="flex items-center gap-2 flex-wrap">
        <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-bold">
          +{{ newSatkers.length }} SATKER BARU
        </span>
        <span class="font-semibold text-emerald-950">Data masuk baru:</span>
        <div class="flex flex-wrap items-center gap-1.5">
          <router-link
            v-for="ns in newSatkers"
            :key="ns.id"
            :to="`/potensi/satker/${ns.id}`"
            class="px-2 py-0.5 rounded bg-white border border-emerald-200 text-emerald-800 font-semibold hover:bg-emerald-100 transition"
          >
            {{ ns.namaSatker }} ({{ ns.institutionName }})
          </router-link>
        </div>
      </div>
    </div>

    <!-- Filters & Satker Table -->
    <div class="bg-white rounded-[12px] border border-slate-200 p-4">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mb-4">
        <select v-model="filters.institution" class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px] bg-white">
          <option value="">Semua Institusi</option>
          <option value="TNI_AL">TNI AL</option>
          <option value="TNI_AU">TNI AU</option>
          <option value="MABES_TNI">Mabes TNI</option>
        </select>
        <select v-model="filters.picId" class="px-3 py-2 rounded-[10px] border border-slate-200 text-[12px] bg-white">
          <option value="">Semua PIC Mandiri</option>
          <option v-for="u in auth.usersList" :key="u.id" :value="u.id">{{ u.name }}</option>
        </select>
        <div class="relative">
          <Search class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-2.5" />
          <input
            v-model="filters.search"
            type="text"
            placeholder="Cari nama/kode satker..."
            class="w-full pl-8 pr-3 py-2 rounded-[10px] border border-slate-200 text-[12px] focus:outline-none focus:border-[#0055D4]"
          />
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-slate-200 text-[11px] font-semibold text-[#64748B] bg-slate-50/70">
              <th class="py-2.5 px-3">No.</th>
              <th class="py-2.5 px-3 cursor-pointer hover:text-[#0F172A]" @click="toggleSort('namaSatker')">Nama Satker ↕</th>
              <th class="py-2.5 px-2">Institusi</th>
              <th class="py-2.5 px-2 text-right cursor-pointer hover:text-[#0F172A]" @click="toggleSort('jumlahPersonel')">Personel ↕</th>
              <th class="py-2.5 px-2 text-right">Payroll Mandiri</th>
              <th class="py-2.5 px-2 text-center">Bank Payroll / Tunkin</th>
              <th class="py-2.5 px-2 text-right cursor-pointer hover:text-[#0F172A]" @click="toggleSort('gapPayroll')">Potensi Second Account ↕</th>
              <th class="py-2.5 px-2">PIC Mandiri</th>
              <th class="py-2.5 px-3 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-[12px]">
            <tr
              v-for="(s, idx) in paginatedSatkers"
              :key="s.id"
              @click="selectedSatker = s"
              class="hover:bg-blue-50/40 cursor-pointer transition"
            >
              <td class="py-2.5 px-3 text-[#64748B]">{{ (page - 1) * perPage + idx + 1 }}</td>
              <td class="py-2.5 px-3 font-semibold text-[#0F172A]">
                <span>{{ s.namaSatker }}</span>
                <span v-if="s.isNew" class="ml-1.5 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold">NEW</span>
              </td>
              <td class="py-2.5 px-2">
                <span class="px-2 py-0.5 rounded bg-slate-100 text-[#003D79] text-[11px] font-semibold">{{ s.institutionName }}</span>
              </td>
              <td class="py-2.5 px-2 text-right font-medium">{{ formatNum(s.jumlahPersonel) }}</td>
              <td class="py-2.5 px-2 text-right font-semibold text-[#003D79]">
                {{ formatNum(getSatkerEksisting(s)) }}
              </td>
              <td class="py-2.5 px-2 text-center">
                <div class="inline-flex items-center gap-1 text-[10px] font-semibold">
                  <span
                    class="px-1.5 py-0.5 rounded"
                    :class="(s.payrollBank || 'Mandiri') === 'Mandiri' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700'"
                    title="Bank Payroll"
                  >
                    {{ s.payrollBank || 'Mandiri' }}
                  </span>
                  <span
                    class="px-1.5 py-0.5 rounded"
                    :class="(s.tunkinBank || 'Mandiri') === 'Mandiri' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700'"
                    title="Bank Tunkin"
                  >
                    {{ s.tunkinBank || 'Bank Lain' }}
                  </span>
                </div>
              </td>
              <td class="py-2.5 px-2 text-right font-bold text-amber-700">
                {{ formatNum(getSatkerPotensi(s)) }}
              </td>
              <td class="py-2.5 px-2 text-[#64748B]">{{ s.picMandiriName }}</td>
              <td class="py-2.5 px-3 text-center" @click.stop>
                <div class="inline-flex items-center gap-1">
                  <button
                    @click="openEditModal(s)"
                    class="inline-flex items-center gap-1 px-2 py-1 rounded bg-slate-100 hover:bg-amber-500 hover:text-white text-[#0F172A] text-[11px] font-semibold transition"
                    title="Edit Satker"
                  >
                    <Pencil class="w-3 h-3" /> Edit
                  </button>
                  <router-link
                    :to="`/potensi/satker/${s.id}`"
                    class="inline-flex items-center gap-1 px-2 py-1 rounded bg-slate-100 hover:bg-[#0055D4] hover:text-white text-[#003D79] text-[11px] font-semibold transition"
                  >
                    <Eye class="w-3 h-3" /> Detail
                  </router-link>
                  <button
                    @click="deletingSatker = s"
                    class="inline-flex items-center gap-1 px-2 py-1 rounded bg-slate-100 hover:bg-red-600 hover:text-white text-red-600 text-[11px] font-semibold transition"
                    title="Hapus Satker"
                  >
                    <Trash2 class="w-3 h-3" /> Hapus
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="paginatedSatkers.length === 0">
              <td colspan="9" class="py-8 text-center text-[#64748B]">Tidak ada data satker yang sesuai filter.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="flex items-center justify-between mt-4 pt-3 border-t border-slate-100 text-[12px] text-[#64748B]">
        <span>Menampilkan {{ paginatedSatkers.length }} dari {{ filteredSatkers.length }} satker</span>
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

    <!-- Right-Side Detail Drawer -->
    <div v-if="selectedSatker" class="fixed inset-0 z-50 flex justify-end bg-slate-900/30" @click.self="selectedSatker = null">
      <div class="w-full max-w-md bg-white h-full shadow-2xl border-l border-slate-200 flex flex-col">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between bg-[#00254D] text-white">
          <div>
            <p class="text-[11px] text-sky-200">{{ selectedSatker.kodeSatker }} • {{ selectedSatker.institutionName }}</p>
            <h3 class="text-[15px] font-bold">{{ selectedSatker.namaSatker }}</h3>
          </div>
          <button @click="selectedSatker = null" class="p-1 rounded hover:bg-white/10">
            <X class="w-4 h-4" />
          </button>
        </div>

        <div class="flex-1 overflow-y-auto p-5 space-y-4 text-[12px]">
          <div class="p-3.5 rounded-[10px] bg-slate-50 border border-slate-200 space-y-1.5">
            <p class="font-bold text-[#0F172A]">Ringkasan Payroll</p>
            <div class="flex justify-between"><span class="text-[#64748B]">Total Personel</span><b>{{ formatNum(selectedSatker.jumlahPersonel) }}</b></div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Existing Payroll</span>
              <b>{{ selectedSatker.givAvailable ? formatNum(selectedSatker.existingPayroll) : 'Belum Tersedia' }}</b>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Bank Payroll</span>
              <b :class="(selectedSatker.payrollBank || 'Mandiri') === 'Mandiri' ? 'text-[#003D79]' : 'text-amber-700'">
                {{ selectedSatker.payrollBank || 'Mandiri' }}
              </b>
            </div>
            <div class="flex justify-between">
              <span class="text-[#64748B]">Bank Tunkin</span>
              <b :class="(selectedSatker.tunkinBank || 'Bank Lain') === 'Mandiri' ? 'text-emerald-700' : 'text-amber-700'">
                {{ selectedSatker.tunkinBank || 'Bank Lain' }}
              </b>
            </div>
            <div class="flex justify-between"><span class="text-[#64748B]">Estimasi Potensi DPK</span><b>Rp {{ selectedSatker.estimasiDpkMiliar }} M</b></div>
          </div>

          <div class="p-3.5 rounded-[10px] border border-slate-200 space-y-1">
            <p class="font-bold text-[#0F172A]">PIC Satker (Eksternal)</p>
            <p v-if="selectedSatker.picSatker?.nama" class="text-[#0F172A] font-medium">{{ selectedSatker.picSatker.nama }} ({{ selectedSatker.picSatker.jabatan }})</p>
            <p v-else class="italic text-slate-400">Belum ada PIC Satker yang ditetapkan</p>
            <p class="text-[#64748B]">Status Hubungan: <span class="font-semibold text-[#0F172A]">{{ selectedSatker.picSatker?.statusHubungan || 'Belum Ada PIC' }}</span></p>
          </div>

          <div class="p-3.5 rounded-[10px] border border-slate-200 space-y-1">
            <p class="font-bold text-[#0F172A]">PIC Akuisisi Mandiri</p>
            <p class="font-semibold text-[#0055D4]">{{ selectedSatker.picMandiriName }}</p>
            <p class="text-[#64748B]">Next Action: <span class="text-[#0F172A]">{{ selectedSatker.nextAction }}</span></p>
            <div class="flex items-center gap-2 pt-1">
              <StatusBadge :status="selectedSatker.prioritas" />
              <StatusBadge :status="selectedSatker.status" />
            </div>
          </div>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50 flex justify-end gap-2">
          <button @click="selectedSatker = null" class="px-3.5 py-2 rounded-[10px] border border-slate-200 bg-white text-[12px] font-semibold">
            Tutup
          </button>
          <router-link
            :to="`/potensi/satker/${selectedSatker.id}`"
            class="px-4 py-2 rounded-[10px] bg-[#003D79] hover:bg-[#0055D4] text-white text-[12px] font-semibold"
          >
            Buka Halaman Detail Satker →
          </router-link>
        </div>
      </div>
    </div>

    <!-- Add Satker Modal -->
    <div v-if="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-5 space-y-4">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-[#0F172A]">Tambah Satker Baru</h3>
          <button @click="showAddModal = false" class="text-slate-400 hover:text-slate-700"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="submitAddSatker" class="space-y-3 text-[12px]">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold mb-1">Kode Satker</label>
              <input v-model="newForm.kodeSatker" required class="w-full px-3 py-2 rounded-lg border border-slate-200" placeholder="AU-006" />
            </div>
            <div>
              <label class="block font-semibold mb-1">Institusi</label>
              <select v-model="newForm.institutionCode" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="TNI_AL">TNI AL</option>
                <option value="TNI_AU">TNI AU</option>
                <option value="MABES_TNI">Mabes TNI</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block font-semibold mb-1">Nama Satker</label>
            <input v-model="newForm.namaSatker" required class="w-full px-3 py-2 rounded-lg border border-slate-200" placeholder="Satker TNI AU — ..." />
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold mb-1">Jumlah Personel</label>
              <input v-model.number="newForm.jumlahPersonel" type="number" min="1" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            </div>
            <div>
              <label class="block font-semibold mb-1">Bank Payroll</label>
              <select v-model="newForm.payrollBank" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="Mandiri">Mandiri (100% Personel)</option>
                <option value="Bank Lain">Bank Lain (100% Personel)</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">Bank Tunkin</label>
              <select v-model="newForm.tunkinBank" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="Mandiri">Mandiri</option>
                <option value="Bank Lain">Bank Lain</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">Prioritas</label>
              <select v-model="newForm.prioritas" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="High">High</option>
                <option value="Medium">Medium</option>
                <option value="Low">Low</option>
              </select>
            </div>
          </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" @click="showAddModal = false" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#003D79] text-white font-semibold">Simpan Satker</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Satker Modal -->
    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-lg max-h-[90vh] overflow-y-auto p-5 space-y-4">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-[#0F172A]">Edit Data Satker</h3>
          <button @click="showEditModal = false" class="text-slate-400 hover:text-slate-700"><X class="w-4 h-4" /></button>
        </div>
        <form @submit.prevent="submitEditSatker" class="space-y-3 text-[12px]">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold mb-1">Kode Satker</label>
              <input v-model="editForm.kodeSatker" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            </div>
            <div>
              <label class="block font-semibold mb-1">Institusi</label>
              <select v-model="editForm.institutionCode" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="TNI_AL">TNI AL</option>
                <option value="TNI_AU">TNI AU</option>
                <option value="MABES_TNI">Mabes TNI</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block font-semibold mb-1">Nama Satker</label>
            <input v-model="editForm.namaSatker" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-semibold mb-1">Jumlah Personel</label>
              <input v-model.number="editForm.jumlahPersonel" type="number" min="1" required class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            </div>
            <div>
              <label class="block font-semibold mb-1">Bank Payroll</label>
              <select v-model="editForm.payrollBank" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="Mandiri">Mandiri (100% Personel)</option>
                <option value="Bank Lain">Bank Lain (100% Personel)</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">Bank Tunkin</label>
              <select v-model="editForm.tunkinBank" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="Mandiri">Mandiri</option>
                <option value="Bank Lain">Bank Lain</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">Data GIV Tersedia</label>
              <select v-model="editForm.givAvailable" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option :value="true">Tersedia</option>
                <option :value="false">Belum Tersedia</option>
              </select>
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <label class="block font-semibold mb-1">Prioritas</label>
              <select v-model="editForm.prioritas" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="High">High</option>
                <option value="Medium">Medium</option>
                <option value="Low">Low</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">Status</label>
              <select v-model="editForm.status" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option value="On Track">On Track</option>
                <option value="On Progress">On Progress</option>
                <option value="Follow Up">Follow Up</option>
                <option value="Blocked">Blocked</option>
                <option value="Closed">Closed</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold mb-1">PIC Mandiri</label>
              <select v-model="editForm.picMandiriId" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                <option v-for="u in auth.usersList" :key="u.id" :value="u.id">{{ u.name }}</option>
              </select>
            </div>
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" @click="showEditModal = false" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#003D79] hover:bg-[#0055D4] text-white font-semibold">Simpan Perubahan</button>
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

    <!-- Delete Confirmation Modal -->
    <div v-if="deletingSatker" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
      <div class="bg-white rounded-[12px] border border-slate-200 w-full max-w-sm max-h-[90vh] overflow-y-auto p-5 space-y-3 text-[12px]">
        <div class="flex items-center justify-between">
          <h3 class="text-[15px] font-bold text-red-600">Hapus Satker</h3>
          <button @click="deletingSatker = null"><X class="w-4 h-4" /></button>
        </div>
        <p class="text-[#334155]">
          Apakah Anda yakin ingin menghapus <strong>{{ deletingSatker.namaSatker }}</strong> ({{ deletingSatker.kodeSatker }})? Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="flex justify-end gap-2 pt-1">
          <button type="button" @click="deletingSatker = null" class="px-3.5 py-2 rounded-lg border border-slate-200 font-semibold">Batal</button>
          <button type="button" @click="confirmDeleteSatker" class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold">Ya, Hapus</button>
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
import { ref, reactive, computed, watch } from 'vue'
import { useRoute } from 'vue-router'
import { Plus, Upload, Download, Search, Eye, X, Pencil, Trash2 } from '@lucide/vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import StatusBadge from '@/components/StatusBadge.vue'
import { exportToExcel, parseExcelOrCsv } from '@/utils/exportHelpers'

const route = useRoute()
const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()

const filters = reactive({
  institution: route.query.institution || '',
  status: '',
  prioritas: '',
  givStatus: '',
  picId: '',
  onlyMandiri: false,
  onlyBankLain: false,
  search: '',
})

// Computed properties for Second Account monitoring
const secondAccountCount = computed(() =>
  cbm.satkers.filter((s) => (s.secondAccountCount || 0) > 0).length
)
const secondAccountWidth = computed(() =>
  cbm.totalSatker > 0 ? (secondAccountCount.value / cbm.totalSatker) * 100 : 0
)
const secondAccountTitle = computed(() =>
  `${secondAccountCount.value} dari ${cbm.totalSatker} satker memiliki second account`
)

watch(() => route.query.institution, (val) => {
  if (val) filters.institution = val
})

watch(filters, () => {
  page.value = 1
})

const sortBy = ref('namaSatker')
const sortDir = ref('asc')
const page = ref(1)
const perPage = 8
const selectedSatker = ref(null)
const showAddModal = ref(false)
const showEditModal = ref(false)
const deletingSatker = ref(null)
const importSummary = ref(null)
const editForm = reactive({
  id: null,
  kodeSatker: '',
  institutionCode: 'TNI_AU',
  namaSatker: '',
  jumlahPersonel: 0,
  secondAccountCount: 0,
  payrollBank: 'Mandiri',
  tunkinBank: 'Bank Lain',
  givAvailable: true,
  prioritas: 'Medium',
  status: 'On Progress',
  picMandiriId: 2,
})

const newForm = reactive({
  kodeSatker: '',
  institutionCode: 'TNI_AU',
  namaSatker: '',
  jumlahPersonel: 500,
  secondAccountCount: 0,
  payrollBank: 'Mandiri',
  tunkinBank: 'Bank Lain',
  prioritas: 'High',
  givAvailable: true,
})

const givSeries = computed(() => [
  cbm.givStats.lengkap,
  cbm.givStats.perluPembaruan,
  cbm.givStats.belumTersedia,
])

const givChartOptions = {
  labels: ['Lengkap', 'Perlu Pembaruan', 'Belum Tersedia'],
  colors: ['#10B981', '#F59E0B', '#EF4444'],
  legend: { show: false },
  dataLabels: { enabled: false },
  plotOptions: { pie: { donut: { size: '68%' } } },
}

const newSatkers = computed(() => cbm.satkers.filter((s) => s.isNew))

const mandiriSatkers = computed(() =>
  cbm.satkers
    .filter((s) => (s.payrollBank || 'Mandiri') === 'Mandiri')
    .sort((a, b) => (Number(b.jumlahPersonel) || 0) - (Number(a.jumlahPersonel) || 0))
)
const mandiriPreview = computed(() => {
  if (!mandiriSatkers.value.length) return 'Belum ada satker Payroll Mandiri'
  const top = mandiriSatkers.value
    .slice(0, 3)
    .map((s) => `${s.namaSatker} (${formatNum(s.jumlahPersonel)})`)
    .join(', ')
  const rest = mandiriSatkers.value.length - 3
  return rest > 0 ? `${top}, +${rest} lainnya` : top
})
const mandiriPreviewTitle = computed(() =>
  mandiriSatkers.value.map((s) => `${s.namaSatker} (${formatNum(s.jumlahPersonel)})`).join(', ')
)

function toggleMandiriFilter() {
  filters.onlyMandiri = !filters.onlyMandiri
  if (filters.onlyMandiri) filters.onlyBankLain = false
}

function toggleBankLainFilter() {
  filters.onlyBankLain = !filters.onlyBankLain
  if (filters.onlyBankLain) filters.onlyMandiri = false
}

const nonMandiriSatkers = computed(() =>
  cbm.satkers
    .filter((s) => (s.payrollBank || 'Mandiri') !== 'Mandiri')
    .sort((a, b) => (Number(b.jumlahPersonel) || 0) - (Number(a.jumlahPersonel) || 0))
)
const nonMandiriPreview = computed(() => {
  if (!nonMandiriSatkers.value.length) return 'Semua satker sudah Mandiri'
  const top = nonMandiriSatkers.value
    .slice(0, 3)
    .map((s) => `${s.namaSatker} (${formatNum(s.jumlahPersonel)})`)
    .join(', ')
  const rest = nonMandiriSatkers.value.length - 3
  return rest > 0 ? `${top}, +${rest} lainnya` : top
})
const nonMandiriPreviewTitle = computed(() =>
  nonMandiriSatkers.value.map((s) => `${s.namaSatker} (${formatNum(s.jumlahPersonel)})`).join(', ')
)

const filteredSatkers = computed(() => {
  return cbm.satkers
    .filter((s) => {
      if (filters.onlyMandiri && (s.payrollBank || 'Mandiri') !== 'Mandiri') return false
      if (filters.onlyBankLain && (s.payrollBank || 'Mandiri') === 'Mandiri') return false
      if (filters.institution && s.institutionCode !== filters.institution) return false
      if (filters.status && s.status !== filters.status) return false
      if (filters.prioritas && s.prioritas !== filters.prioritas) return false
      if (filters.givStatus === 'belumTersedia' && s.givAvailable) return false
      if (filters.givStatus === 'lengkap' && (!s.givAvailable || !s.picSatker?.nama)) return false
      if (filters.givStatus === 'perluPembaruan' && (!s.givAvailable || s.picSatker?.nama)) return false
      if (filters.picId && s.picMandiriId !== Number(filters.picId)) return false
      if (filters.search) {
        const q = filters.search.toLowerCase()
        if (!s.namaSatker.toLowerCase().includes(q) && !s.kodeSatker.toLowerCase().includes(q)) return false
      }
      if (filters.secondAccount === 'ya' && (s.secondAccountCount || 0) <= 0) return false
      if (filters.secondAccount === 'tidak' && (s.secondAccountCount || 0) > 0) return false
      return true
    })
    .sort((a, b) => {
      const getSortVal = (item) => {
        if (sortBy.value === 'gapPayroll') {
          return getSatkerPotensi(item)
        }
        return item[sortBy.value]
      }
      const av = getSortVal(a)
      const bv = getSortVal(b)
      if (typeof av === 'number' && typeof bv === 'number') {
        return sortDir.value === 'asc' ? av - bv : bv - av
      }
      return sortDir.value === 'asc'
        ? String(av).localeCompare(String(bv))
        : String(bv).localeCompare(String(av))
    })
})

const totalPages = computed(() => Math.max(1, Math.ceil(filteredSatkers.value.length / perPage)))
const paginatedSatkers = computed(() => {
  const start = (page.value - 1) * perPage
  return filteredSatkers.value.slice(start, start + perPage)
})

function toggleSort(col) {
  if (sortBy.value === col) sortDir.value = sortDir.value === 'asc' ? 'desc' : 'asc'
  else {
    sortBy.value = col
    sortDir.value = 'asc'
  }
}

function submitAddSatker() {
  cbm.addSatker({ ...newForm }, auth.user?.name)
  ui.notify('Satker baru berhasil ditambahkan')
  showAddModal.value = false
  newForm.kodeSatker = ''
  newForm.namaSatker = ''
}

function openEditModal(s) {
  editForm.id = s.id
  editForm.kodeSatker = s.kodeSatker
  editForm.institutionCode = s.institutionCode
  editForm.namaSatker = s.namaSatker
  editForm.jumlahPersonel = s.jumlahPersonel
  editForm.secondAccountCount = s.secondAccountCount ?? 0
  editForm.payrollBank = s.payrollBank || 'Mandiri'
  editForm.tunkinBank = s.tunkinBank || 'Bank Lain'
  editForm.givAvailable = Boolean(s.givAvailable)
  editForm.prioritas = s.prioritas
  editForm.status = s.status
  editForm.picMandiriId = s.picMandiriId
  showEditModal.value = true
}

function submitEditSatker() {
  const picUser = auth.usersList.find((u) => u.id === Number(editForm.picMandiriId))
  const updated = cbm.updateSatker(
    editForm.id,
    {
      kodeSatker: editForm.kodeSatker,
      institutionCode: editForm.institutionCode,
      namaSatker: editForm.namaSatker,
      jumlahPersonel: editForm.jumlahPersonel,
      secondAccountCount: editForm.payrollBank === 'Mandiri' ? 0 : editForm.secondAccountCount,
      payrollBank: editForm.payrollBank,
      tunkinBank: editForm.tunkinBank,
      givAvailable: editForm.givAvailable,
      prioritas: editForm.prioritas,
      status: editForm.status,
      picMandiriId: Number(editForm.picMandiriId),
      picMandiriName: picUser?.name || 'Rizky Maulana',
    },
    auth.user?.name
  )
  if (updated && selectedSatker.value?.id === updated.id) {
    selectedSatker.value = updated
  }
  ui.notify('Data satker berhasil diperbarui')
  showEditModal.value = false
}

function confirmDeleteSatker() {
  if (!deletingSatker.value) return
  const target = deletingSatker.value
  cbm.deleteSatker(target.id, auth.user?.name)
  if (selectedSatker.value?.id === target.id) selectedSatker.value = null
  if (showEditModal.value && editForm.id === target.id) showEditModal.value = false
  deletingSatker.value = null
  if (page.value > totalPages.value) {
    page.value = Math.max(1, totalPages.value)
  }
  ui.notify(`Satker "${target.namaSatker}" berhasil dihapus`)
}

function handleExport() {
  const rows = filteredSatkers.value.map((s, i) => ({
    No: i + 1,
    Kode: s.kodeSatker,
    Nama_Satker: s.namaSatker,
    Institusi: s.institutionName,
    Personel: s.jumlahPersonel,
    Payroll_Mandiri: getSatkerEksisting(s),
    Potensi_Akuisisi: getSatkerPotensi(s),
    Bank_Payroll: s.payrollBank || 'Mandiri',
    Bank_Tunkin: s.tunkinBank || 'Bank Lain',
    PIC_Mandiri: s.picMandiriName,
    Prioritas: s.prioritas,
    Status: s.status,
  }))
  exportToExcel(rows, 'Satker_Payroll', 'CBM_Satker_Payroll')
  ui.notify('Data Satker berhasil diekspor ke Excel')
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

function getSatkerEksisting(s) {
  return (s.payrollBank || 'Mandiri') === 'Mandiri' ? (Number(s.jumlahPersonel) || 0) : 0
}

function getSatkerPotensi(s) {
  return (s.payrollBank || 'Mandiri') === 'Mandiri' ? 0 : (Number(s.jumlahPersonel) || 0)
}

function formatNum(v) {
  return Number(v || 0).toLocaleString('id-ID')
}
</script>
