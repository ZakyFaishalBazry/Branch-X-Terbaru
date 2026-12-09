<template>
  <div class="space-y-7 text-slate-900">
    <!-- 1. KPI Row -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">

      <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="h-1 w-full bg-gradient-to-r from-[#0284C7] to-[#38BDF8]"></div>
        <div class="p-4">
          <div class="flex items-center justify-between text-slate-500">
            <span class="text-xs font-medium">Potensi Payroll Baru</span>
            <span class="w-7 h-7 rounded-full bg-sky-50 text-[#0284C7] flex items-center justify-center">
              <Users class="w-4 h-4" />
            </span>
          </div>
          <div class="mt-2 tabular-nums">
            <span class="text-2xl font-bold text-[#00254D]">{{ formatNum(cbm.potensiPayrollBaru) }}</span>
          </div>
          <p class="mt-1 text-xs text-slate-500">Personel belum payroll Mandiri</p>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="h-1 w-full bg-gradient-to-r from-[#4F46E5] to-[#A855F7]"></div>
        <div class="p-4">
          <div class="flex items-center justify-between text-slate-500">
            <span class="text-xs font-medium">Potensi DPK</span>
            <span class="w-7 h-7 rounded-full bg-indigo-50 text-[#4F46E5] flex items-center justify-center">
              <Wallet class="w-4 h-4" />
            </span>
          </div>
          <div class="mt-2 tabular-nums">
            <span class="text-2xl font-bold text-[#00254D]">Rp {{ cbm.totalPotensiDpkMiliar }} M</span>
          </div>
          <p class="mt-1 text-xs text-slate-500">Ekosistem Satker & Vendor L1–L3</p>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="h-1 w-full bg-gradient-to-r from-[#059669] to-[#34D399]"></div>
        <div class="p-4">
          <div class="flex items-center justify-between text-slate-500">
            <span class="text-xs font-medium">Realisasi Kunjungan Bulan Ini</span>
            <span class="w-7 h-7 rounded-full bg-emerald-50 text-[#059669] flex items-center justify-center">
              <CheckCircle2 class="w-4 h-4" />
            </span>
          </div>
          <div class="mt-2 flex items-baseline gap-2 tabular-nums">
            <span class="text-2xl font-bold text-[#00254D]">
              {{ visitStats.visited }} / {{ visitStats.total }}
            </span>
            <span class="text-xs font-semibold text-[#059669]">{{ visitStats.pct }}%</span>
          </div>
          <p class="mt-1 text-xs text-slate-500">Satker dikunjungi bulan berjalan</p>
        </div>
      </div>
    </section>

    <!-- 2. Kinerja Produk & 3 Ekosistem Bisnis Utama -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <!-- 3 Ekosistem Bisnis Utama -->
      <div class="lg:col-span-7 min-w-0 bg-white rounded-lg border border-slate-200/90 p-5 flex flex-col justify-between">
        <div class="min-w-0">
          <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <h2 class="text-sm font-bold text-[#00254D]">3 Ekosistem Bisnis Utama</h2>
            <span class="text-[11px] text-slate-400">Klik untuk filter Satker & Payroll</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button
              v-for="inst in cbm.institutionSummaries"
              :key="inst.code"
              type="button"
              @click="goToInstitution(inst.code)"
              class="min-w-0 text-left rounded-xl border border-slate-200/80 hover:border-[#003D79] overflow-hidden shadow-xs transition-all bg-white cursor-pointer flex flex-col justify-between"
            >
              <div
                class="px-4 py-3 text-white flex items-center justify-between gap-2 bg-gradient-to-r"
                :class="inst.code === 'TNI_AL' ? 'from-[#0284C7] to-[#0EA5E9]' : inst.code === 'TNI_AU' ? 'from-[#0D9488] to-[#14B8A6]' : 'from-[#0F172A] to-[#1E3A8A]'"
              >
                <div class="flex items-center gap-2 min-w-0">
                  <span class="w-7 h-7 rounded-lg bg-white/90 flex items-center justify-center shrink-0 p-0.5">
                    <img :src="institutionLogos[inst.code] || logoTni" :alt="inst.name" class="w-full h-full object-contain" />
                  </span>
                  <span class="text-sm font-bold truncate">{{ inst.name }}</span>
                </div>
                <span class="text-[11px] font-semibold bg-white/15 px-2 py-0.5 rounded-full tabular-nums shrink-0">{{ inst.totalSatker }} Satker</span>
              </div>

              <div class="p-4">
                <dl class="space-y-2 text-xs tabular-nums">
                  <div class="flex justify-between">
                    <dt class="text-slate-500">Total Personel</dt>
                    <dd class="font-semibold text-slate-900">{{ formatNum(inst.totalPersonel) }}</dd>
                  </div>
                  <div class="flex justify-between">
                    <dt class="text-slate-500">Existing Payroll</dt>
                    <dd class="font-semibold text-slate-900">{{ formatNum(inst.existingPayroll) }}</dd>
                  </div>
                  <div>
                    <div class="flex justify-between mb-1">
                      <dt class="text-slate-500">Penetrasi</dt>
                      <dd
                        class="font-semibold"
                        :class="inst.penetrasiPct >= 80 ? 'text-emerald-700' : inst.penetrasiPct < 40 ? 'text-rose-600' : 'text-[#0055D4]'"
                      >
                        {{ inst.penetrasiPct }}%
                      </dd>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                      <div
                        class="h-full rounded-full transition-all duration-300"
                        :class="inst.penetrasiPct >= 80 ? 'bg-emerald-500' : inst.penetrasiPct < 40 ? 'bg-rose-500' : 'bg-[#0055D4]'"
                        :style="{ width: Math.min(100, inst.penetrasiPct) + '%' }"
                      ></div>
                    </div>
                  </div>
                  <div class="flex justify-between pt-1 border-t border-slate-100">
                    <dt class="text-slate-500">Peluang Baru</dt>
                    <dd class="font-bold text-[#003D79]">+{{ formatNum(inst.potensiPayrollBaru) }}</dd>
                  </div>
                </dl>
              </div>

              <p class="px-4 py-2.5 border-t border-slate-100 text-[11px] font-medium text-slate-600">
                {{ inst.strategyFocus }}
              </p>
            </button>
          </div>

          <!-- Bar Chart: 3 Core Satker -->
          <div class="mt-4 pt-4 border-t border-slate-100 min-w-0">
            <div class="flex flex-wrap items-center justify-between gap-1 mb-1">
              <p class="text-xs font-bold text-[#003D79]">Perbandingan Payroll per Institusi</p>
              <span class="text-[11px] text-[#64748B]">Payroll Mandiri vs Potensi Bank Lain</span>
            </div>
            <apexchart type="bar" width="100%" height="220" :options="coreBarOptions" :series="coreBarSeries" />
          </div>
        </div>
      </div>

      <!-- Kinerja PIC Mandiri (di sebelah 3 Ekosistem Bisnis Utama) -->
      <div class="lg:col-span-5 min-w-0 bg-white rounded-lg border border-slate-200/90 p-5 space-y-3">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="text-sm font-bold text-[#00254D]">Kinerja PIC Mandiri</h2>
            <p class="text-[11px] text-slate-500">Data real per PIC &amp; kunjungan bulan berjalan.</p>
          </div>
          <span class="text-[11px] font-semibold text-[#003D79]">{{ picPerformance.length }} PIC</span>
        </div>
        <div class="space-y-2.5 max-h-[380px] overflow-y-auto pr-1">
          <div v-for="(pic, idx) in picPerformance" :key="pic.name" class="p-3 rounded-lg border border-slate-200 bg-slate-50/60 space-y-2 text-xs">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <span
                  class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold shrink-0"
                  :class="idx === 0 ? 'bg-[#FFCA08] text-[#00254D]' : idx === 1 ? 'bg-slate-300 text-slate-800' : idx === 2 ? 'bg-amber-200 text-amber-900' : 'bg-slate-200 text-slate-600'"
                >
                  #{{ idx + 1 }}
                </span>
                <span class="font-bold text-[#00254D]">{{ pic.name }}</span>
              </div>
              <span class="px-2 py-0.5 rounded bg-blue-50 text-[#003D79] text-[10px] font-semibold">{{ pic.totalSatker }} Satker</span>
            </div>
            <div class="grid grid-cols-2 gap-2 text-[11px]">
              <div>
                <p class="text-slate-500">Total Personel</p>
                <p class="font-bold text-slate-900">{{ formatNum(pic.totalPersonel) }}</p>
              </div>
              <div>
                <p class="text-slate-500">Payroll Mandiri</p>
                <p class="font-bold text-[#0055D4]">{{ formatNum(pic.payrollMandiri) }}</p>
              </div>
            </div>
            <div>
              <div class="flex justify-between text-[11px] mb-1">
                <span class="text-slate-500">Visit Bulan Ini</span>
                <span class="font-bold text-emerald-700">{{ pic.visitedThisMonth }} / {{ pic.totalSatker }} ({{ pic.visitPct }}%)</span>
              </div>
              <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden">
                <div class="h-full bg-emerald-500 rounded-full" :style="{ width: pic.visitPct + '%' }"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Tab Switcher: Layanan Satker vs Kalkulator KSM -->
    <div class="inline-flex items-center gap-1 p-1 rounded-lg bg-slate-100 border border-slate-200/80">
      <button
        type="button"
        @click="activeTab = 'layanan'"
        class="px-3.5 py-1.5 rounded-md text-xs font-semibold transition cursor-pointer"
        :class="activeTab === 'layanan' ? 'bg-white text-[#003D79] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
      >
        Status Layanan &amp; Daftar Satker
      </button>
      <button
        type="button"
        @click="activeTab = 'kalkulator'"
        class="px-3.5 py-1.5 rounded-md text-xs font-semibold transition cursor-pointer"
        :class="activeTab === 'kalkulator' ? 'bg-white text-[#003D79] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
      >
        Kalkulator Potensi KSM
      </button>
    </div>

    <!-- 3. Status Layanan per Satker -->
    <section v-show="activeTab === 'layanan'" class="bg-white rounded-lg border border-slate-200/90 p-5 space-y-5">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
          <h2 class="text-sm font-bold text-[#00254D]">Status Layanan per Satker</h2>
          <span class="text-[11px] text-amber-700 font-medium">Data Simulasi</span>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs">
          <div class="inline-flex rounded-md border border-slate-200 p-0.5 bg-slate-50">
            <button
              v-for="c in coreOptions"
              :key="c.code"
              type="button"
              @click="selectCore(c.code)"
              class="px-3 py-1 rounded font-medium transition-colors cursor-pointer"
              :class="selectedCore === c.code ? 'bg-[#003D79] text-white' : 'text-slate-600 hover:text-slate-900'"
            >
              {{ c.label }}
            </button>
          </div>

          <div class="inline-flex rounded-md border border-slate-200 p-0.5 bg-slate-50">
            <button
              type="button"
              @click="selectService('payroll')"
              class="px-3 py-1 rounded font-medium transition-colors cursor-pointer"
              :class="selectedService === 'payroll' ? 'bg-[#FFCA08] text-[#00254D] font-semibold' : 'text-slate-600 hover:text-slate-900'"
            >
              Payroll Gaji
            </button>
            <button
              type="button"
              @click="selectService('tunkin')"
              class="px-3 py-1 rounded font-medium transition-colors cursor-pointer"
              :class="selectedService === 'tunkin' ? 'bg-[#FFCA08] text-[#00254D] font-semibold' : 'text-slate-600 hover:text-slate-900'"
            >
              Tunkin
            </button>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Chart & Legend -->
        <div class="lg:col-span-5 min-w-0 space-y-3">
          <div class="flex items-center justify-between">
            <p class="text-xs font-semibold text-slate-700">
              {{ selectedService === 'payroll' ? 'Payroll Gaji' : 'Tunjangan Kinerja (Tunkin)' }} — {{ activeCoreLabel }}
            </p>
            <button
              v-if="selectedSliceStatus"
              type="button"
              @click="selectedSliceStatus = ''"
              class="text-xs font-medium text-[#0055D4] hover:underline cursor-pointer"
            >
              Reset
            </button>
          </div>

          <div v-if="coreSatkers.length === 0" class="py-10 text-center text-xs text-slate-400">
            Belum ada data
          </div>

          <template v-else>
            <div class="flex justify-center min-w-0 overflow-hidden">
              <apexchart
                type="pie"
                width="100%"
                height="220"
                :options="servicePieOptions"
                :series="servicePieSeries"
              />
            </div>

            <div class="space-y-1.5">
              <button
                v-for="item in serviceBreakdown"
                :key="item.status"
                type="button"
                @click="toggleSlice(item.status)"
                class="w-full flex items-center justify-between px-3 py-2 rounded-md border text-xs transition-colors text-left cursor-pointer tabular-nums"
                :class="selectedSliceStatus === item.status
                  ? 'border-[#003D79] bg-blue-50/50 font-semibold text-[#00254D]'
                  : 'border-slate-200/80 hover:bg-slate-50 text-slate-700'"
              >
                <span class="flex items-center gap-2">
                  <span class="w-2.5 h-2.5 rounded-full shrink-0" :style="{ backgroundColor: item.color }"></span>
                  <span>{{ item.status }}</span>
                </span>
                <span class="font-semibold text-slate-900">{{ item.count }} ({{ item.pct }}%)</span>
              </button>
            </div>
          </template>
        </div>

        <!-- Satker List & Core Allocation -->
        <div class="lg:col-span-7 min-w-0 space-y-4">
          <div class="rounded-lg border border-slate-200/90 overflow-hidden">
            <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between text-xs">
              <span class="font-semibold text-slate-800">
                Daftar Satker {{ selectedSliceStatus ? `— ${selectedSliceStatus}` : `(${activeCoreLabel})` }}
              </span>
              <span class="text-slate-500 tabular-nums">
                {{ filteredServiceSatkers.length }} / {{ coreSatkers.length }} satker
              </span>
            </div>

            <div class="divide-y divide-slate-100 max-h-[300px] overflow-y-auto">
              <div
                v-for="row in filteredServiceSatkers"
                :key="row.satker.id"
                class="p-3.5 hover:bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs"
              >
                <div class="space-y-1 min-w-0">
                  <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-semibold text-slate-900">{{ row.satker.namaSatker }}</span>
                    <span class="text-[11px] font-medium text-[#003D79]">• {{ row.info.status }}</span>
                  </div>
                  <p class="text-[11px] text-slate-500">
                    Bank: <span class="text-slate-700 font-medium">{{ row.info.banks.join(', ') }}</span>
                    <span class="mx-1.5">·</span>
                    PIC: <span class="text-slate-700 font-medium">{{ row.satker.picMandiriName }}</span>
                  </p>
                  <p class="text-[11px] text-slate-500">
                    Tindak lanjut: <span class="text-slate-700">{{ row.satker.nextAction }}</span>
                  </p>
                </div>

                <button
                  type="button"
                  @click="openServiceEdit(row.satker)"
                  class="shrink-0 px-3 py-1.5 rounded-md border border-slate-200 text-slate-700 hover:border-[#003D79] hover:text-[#003D79] text-[11px] font-medium transition-colors cursor-pointer"
                >
                  Edit
                </button>
              </div>

              <div v-if="filteredServiceSatkers.length === 0" class="p-8 text-center text-xs text-slate-400">
                Belum ada satker pada kategori ini.
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Kalkulator Potensi Baki Debet (Bade) Kredit KSM -->
    <div v-show="activeTab === 'kalkulator'" class="bg-white rounded-[12px] border border-slate-200 p-5 space-y-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
        <div>
          <h2 class="text-[15px] font-bold text-[#003D79]">Kalkulator Potensi Baki Debet (Bade) Kredit KSM</h2>
          <p class="text-[12px] text-[#64748B]">Simulasi potensi penambahan baki debet KSM dari sisa pegawai Payroll Mandiri yang belum booking KSM.</p>
        </div>
        <span class="px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-[#003D79] text-[11px] font-semibold self-start">
          Simulasi Interaktif
        </span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-[12px]">
        <div class="p-3.5 rounded-[10px] bg-slate-50 border border-slate-200">
          <label class="block font-semibold text-[#0F172A] mb-1">Total Bade KSM Existing (Rp Miliar)</label>
          <input v-model.number="ksmSim.totalBadeMiliar" type="number" step="0.1" min="0" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white font-bold text-[#003D79]" />
        </div>
        <div class="p-3.5 rounded-[10px] bg-slate-50 border border-slate-200">
          <label class="block font-semibold text-[#0F172A] mb-1">Pegawai Sudah Booking KSM</label>
          <input v-model.number="ksmSim.pegawaiBooked" type="number" min="1" class="w-full px-3 py-2 rounded-lg border border-slate-200 bg-white font-bold text-[#003D79]" />
        </div>
        <div class="p-3.5 rounded-[10px] bg-blue-50/60 border border-blue-200">
          <label class="block font-semibold text-[#003D79] mb-1">Simulasi Target Akuisisi (Pegawai)</label>
          <input v-model.number="ksmSim.targetPegawai" type="number" min="0" :max="ksmSisaPegawai" class="w-full px-3 py-2 rounded-lg border border-blue-200 bg-white font-bold text-[#0055D4]" />
          <p v-if="ksmSim.targetPegawai > ksmSisaPegawai" class="text-[11px] text-amber-700 mt-1">
            Target dibatasi maksimal {{ formatNum(ksmSisaPegawai) }} pegawai (sisa yang belum KSM).
          </p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 rounded-[10px] border border-slate-200 bg-white">
          <p class="text-[11px] font-semibold text-[#64748B]">Rata-rata Bade per Pegawai</p>
          <p class="text-xl font-bold text-[#0F172A] mt-1">Rp {{ formatNum(ksmAvgBadeJuta) }} Juta</p>
          <p class="text-[11px] text-[#64748B]">Total Bade Existing ÷ Pegawai Booked</p>
        </div>
        <div class="p-4 rounded-[10px] border border-slate-200 bg-white">
          <p class="text-[11px] font-semibold text-[#64748B]">Sisa Pegawai Belum KSM</p>
          <p class="text-xl font-bold text-amber-600 mt-1">{{ formatNum(ksmSisaPegawai) }} Pegawai</p>
          <p class="text-[11px] text-[#64748B]">Payroll Mandiri ({{ formatNum(cbm.existingPayroll) }}) − Booked</p>
        </div>
        <div class="p-4 rounded-[10px] border border-emerald-200 bg-emerald-50/50">
          <p class="text-[11px] font-semibold text-emerald-800">Potensi Penambahan Bade</p>
          <p class="text-xl font-bold text-emerald-700 mt-1">Rp {{ ksmPotensiTambahMiliar }} Miliar</p>
          <p class="text-[11px] text-emerald-700">{{ formatNum(effectiveTargetPegawai) }} pegawai × Rp {{ formatNum(ksmAvgBadeJuta) }} Juta</p>
          <p class="text-[11px] text-emerald-700/80 mt-1">Asumsi: potensi dihitung menggunakan rata-rata Bade per pegawai existing.</p>
        </div>
      </div>
    </div>

    <!-- 5. Modal Edit Data Satker -->
    <div
      v-if="editingServiceSatker"
      class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4"
    >
      <div class="bg-white rounded-lg border border-slate-200 w-full max-w-lg p-5 space-y-4 max-h-[90vh] overflow-y-auto text-xs">
        <div class="flex items-center justify-between">
          <h3 class="text-sm font-bold text-[#00254D]">Edit Data Layanan Satker</h3>
          <button
            type="button"
            @click="editingServiceSatker = null"
            class="p-1 text-slate-400 hover:text-slate-700 cursor-pointer"
          >
            <X class="w-4 h-4" />
          </button>
        </div>

        <form @submit.prevent="saveServiceEdit" class="space-y-3">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block font-medium text-slate-700 mb-1">Core</label>
              <select
                v-model="svcForm.institutionCode"
                class="w-full px-3 py-2 rounded-md border border-slate-200 bg-white focus:outline-none focus:border-[#003D79]"
              >
                <option value="TNI_AL">TNI AL</option>
                <option value="TNI_AU">TNI AU</option>
                <option value="MABES_TNI">Mabes TNI</option>
              </select>
            </div>
            <div>
              <label class="block font-medium text-slate-700 mb-1">PIC Mandiri</label>
              <input
                v-model="svcForm.picMandiriName"
                required
                class="w-full px-3 py-2 rounded-md border border-slate-200 focus:outline-none focus:border-[#003D79]"
              />
            </div>
          </div>

          <div>
            <label class="block font-medium text-slate-700 mb-1">Nama Satker</label>
            <input
              v-model="svcForm.namaSatker"
              required
              class="w-full px-3 py-2 rounded-md border border-slate-200 focus:outline-none focus:border-[#003D79]"
            />
          </div>

          <div class="p-3 rounded-md border border-slate-200/90 space-y-2">
            <div class="flex items-center justify-between">
              <span class="font-semibold text-slate-800">Bank Penyalur Payroll Gaji</span>
              <label class="inline-flex items-center gap-1.5 text-[11px] text-slate-600 cursor-pointer">
                <input v-model="svcForm.payrollVerified" type="checkbox" class="rounded border-slate-300" />
                Terverifikasi
              </label>
            </div>
            <div class="flex flex-wrap gap-2">
              <label
                v-for="b in bankChoices"
                :key="'p-' + b"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded border border-slate-200 cursor-pointer"
              >
                <input v-model="svcForm.payrollBanks" type="checkbox" :value="b" />
                <span>{{ b }}</span>
              </label>
            </div>
          </div>

          <div class="p-3 rounded-md border border-slate-200/90 space-y-2">
            <div class="flex items-center justify-between">
              <span class="font-semibold text-slate-800">Bank Penyalur Tunkin</span>
              <label class="inline-flex items-center gap-1.5 text-[11px] text-slate-600 cursor-pointer">
                <input v-model="svcForm.tunkinVerified" type="checkbox" class="rounded border-slate-300" />
                Terverifikasi
              </label>
            </div>
            <div class="flex flex-wrap gap-2">
              <label
                v-for="b in bankChoices"
                :key="'t-' + b"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded border border-slate-200 cursor-pointer"
              >
                <input v-model="svcForm.tunkinBanks" type="checkbox" :value="b" />
                <span>{{ b }}</span>
              </label>
            </div>
          </div>

          <div>
            <label class="block font-medium text-slate-700 mb-1">Langkah Berikutnya (Tindak Lanjut)</label>
            <textarea
              v-model="svcForm.nextAction"
              rows="2"
              required
              class="w-full px-3 py-2 rounded-md border border-slate-200 focus:outline-none focus:border-[#003D79]"
            ></textarea>
          </div>

          <div class="flex justify-end gap-2 pt-2">
            <button
              type="button"
              @click="editingServiceSatker = null"
              class="px-3.5 py-1.5 rounded-md border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium cursor-pointer"
            >
              Batal
            </button>
            <button
              type="submit"
              class="px-4 py-1.5 rounded-md bg-[#003D79] hover:bg-[#0055D4] text-white font-medium transition-colors cursor-pointer"
            >
              Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, reactive, watch, nextTick } from 'vue'
import { useRouter } from 'vue-router'
import {
  Target, Users, Wallet, BarChart3, Landmark, Lightbulb, CheckCircle2, ClipboardList, HandCoins, X,
} from '@lucide/vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import StatusBadge from '@/components/StatusBadge.vue'
import logoTni from '@/assets/Tentara Nasional Indonesia (TNI) Logo - Colored - zonalogo.com.svg'
import logoTniAl from '@/assets/TNI Angkatan Laut (AL) Logo - Colored - zonalogo.com.svg'
import logoTniAu from '@/assets/TNI Angkatan Udara (AU) Logo - Colored - zonalogo.com.svg'

const institutionLogos = {
  TNI_AL: logoTniAl,
  TNI_AU: logoTniAu,
  MABES_TNI: logoTni,
}

const router = useRouter()
const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()

const visitStats = computed(() => {
  const total = cbm.satkers.length
  const visited = cbm.satkers.filter((s) => cbm.getSatkerVisitStatus(s).visitedThisMonth).length
  const pct = total > 0 ? Math.round((visited / total) * 100) : 0
  return { total, visited, pct }
})

// Kinerja PIC Mandiri — Ranking (minimal 4 PIC dari daftar RM/Sales & CS + data real satker)
const picPerformance = computed(() => {
  const map = new Map()
  for (const u of auth.usersList) {
    if (u.role === 'rm_sales' || u.role === 'teller_cs') {
      map.set(u.name, { name: u.name, totalSatker: 0, totalPersonel: 0, payrollMandiri: 0, visitedThisMonth: 0 })
    }
  }
  for (const s of cbm.satkers) {
    const name = s.picMandiriName || 'Belum Ditugaskan'
    if (!map.has(name)) {
      map.set(name, { name, totalSatker: 0, totalPersonel: 0, payrollMandiri: 0, visitedThisMonth: 0 })
    }
    const entry = map.get(name)
    entry.totalSatker += 1
    entry.totalPersonel += Number(s.jumlahPersonel) || 0
    if ((s.payrollBank || 'Mandiri') === 'Mandiri') {
      entry.payrollMandiri += Number(s.jumlahPersonel) || 0
    }
    if (cbm.getSatkerVisitStatus(s).visitedThisMonth) {
      entry.visitedThisMonth += 1
    }
  }
  return Array.from(map.values())
    .map((p) => ({
      ...p,
      visitPct: p.totalSatker > 0 ? Math.round((p.visitedThisMonth / p.totalSatker) * 100) : 0,
    }))
    .sort((a, b) => b.totalPersonel - a.totalPersonel || b.payrollMandiri - a.payrollMandiri || b.visitPct - a.visitPct)
})

// Kalkulator Potensi Baki Debet (Bade) Kredit KSM
const ksmSim = reactive({
  totalBadeMiliar: 28.5,
  pegawaiBooked: 230,
  targetPegawai: 100,
})

const ksmAvgBadeJuta = computed(() => {
  if (!ksmSim.pegawaiBooked || ksmSim.pegawaiBooked <= 0) return 0
  return Number(((ksmSim.totalBadeMiliar * 1000) / ksmSim.pegawaiBooked).toFixed(1))
})

const activeTab = ref('layanan')

watch(activeTab, async (tab) => {
  if (tab === 'layanan') {
    await nextTick()
    window.dispatchEvent(new Event('resize'))
  }
})

const ksmSisaPegawai = computed(() =>
  Math.max(0, (cbm.existingPayroll || 0) - (ksmSim.pegawaiBooked || 0))
)

const effectiveTargetPegawai = computed(() =>
  Math.min(Math.max(0, ksmSim.targetPegawai || 0), ksmSisaPegawai.value)
)

const ksmPotensiTambahMiliar = computed(() => {
  const tambahJuta = effectiveTargetPegawai.value * ksmAvgBadeJuta.value
  return (tambahJuta / 1000).toFixed(2)
})

// Bar Chart 3 Core Satker (mengikuti data live cbm.institutionSummaries)
const coreBarSeries = computed(() => [
  {
    name: 'Payroll di Mandiri',
    data: cbm.institutionSummaries.map((i) => i.existingPayroll),
  },
  {
    name: 'Potensi Bank Lain',
    data: cbm.institutionSummaries.map((i) => i.potensiPayrollBaru),
  },
])

const coreBarOptions = computed(() => ({
  chart: {
    type: 'bar',
    toolbar: { show: false },
    fontFamily: 'Plus Jakarta Sans, sans-serif',
  },
  colors: ['#003D79', '#FFCA08'],
  plotOptions: {
    bar: {
      horizontal: false,
      columnWidth: '48%',
      borderRadius: 5,
      borderRadiusApplication: 'end',
    },
  },
  dataLabels: { enabled: false },
  stroke: { show: true, width: 2, colors: ['transparent'] },
  xaxis: {
    categories: cbm.institutionSummaries.map((i) => i.name),
    labels: { style: { colors: '#64748B', fontSize: '11px', fontWeight: 600 } },
  },
  yaxis: {
    labels: {
      style: { colors: '#64748B', fontSize: '11px' },
      formatter: (val) => Number(val || 0).toLocaleString('id-ID'),
    },
  },
  grid: { borderColor: '#F1F5F9', strokeDashArray: 4 },
  legend: { position: 'top', horizontalAlign: 'right', fontSize: '11px' },
  tooltip: {
    y: { formatter: (val) => `${Number(val || 0).toLocaleString('id-ID')} personel` },
  },
}))

// Pemetaan Layanan Satker (Core + Payroll/Tunkin + Pie Chart)
const coreOptions = [
  { code: 'TNI_AL', label: 'TNI AL' },
  { code: 'TNI_AU', label: 'TNI AU' },
  { code: 'MABES_TNI', label: 'Mabes TNI' },
]
const bankChoices = ['Mandiri', 'BRI', 'BNI', 'BTN', 'BSI', 'Bank Lain']
const selectedCore = ref('TNI_AU')
const selectedService = ref('payroll')
const selectedSliceStatus = ref('')
const editingServiceSatker = ref(null)
const svcForm = reactive({
  id: null,
  institutionCode: 'TNI_AU',
  namaSatker: '',
  picMandiriName: '',
  payrollBanks: ['Mandiri'],
  payrollVerified: true,
  tunkinBanks: ['Bank Lain'],
  tunkinVerified: true,
  nextAction: '',
})

const activeCoreLabel = computed(() => coreOptions.find((c) => c.code === selectedCore.value)?.label || '')
const activeCoreAllocation = computed(() => cbm.coreBankAllocations[selectedCore.value] || null)
const coreSatkers = computed(() => cbm.satkers.filter((s) => s.institutionCode === selectedCore.value))

const coreSatkerInfos = computed(() =>
  coreSatkers.value.map((satker) => ({
    satker,
    info: cbm.getSatkerServiceInfo(satker, selectedService.value),
  }))
)

const serviceBreakdown = computed(() => {
  const total = coreSatkerInfos.value.length
  const statuses = [
    { status: 'Mandiri sudah masuk', color: '#003D79' },
    { status: 'Masih di bank lain', color: '#FFCA08' },
    { status: 'Perlu verifikasi', color: '#94A3B8' },
  ]
  return statuses.map((st) => {
    const count = coreSatkerInfos.value.filter((r) => r.info.status === st.status).length
    const pct = total > 0 ? ((count / total) * 100).toFixed(1) : '0.0'
    return { ...st, count, pct }
  })
})

const servicePieSeries = computed(() => serviceBreakdown.value.map((s) => s.count))

const servicePieOptions = computed(() => ({
  labels: serviceBreakdown.value.map((s) => s.status),
  colors: serviceBreakdown.value.map((s) => s.color),
  legend: { show: false },
  dataLabels: { enabled: true, formatter: (val) => `${val.toFixed(0)}%` },
  chart: {
    events: {
      dataPointSelection: (_event, _chartContext, config) => {
        const clicked = serviceBreakdown.value[config.dataPointIndex]?.status
        if (clicked) toggleSlice(clicked)
      },
    },
  },
}))

const filteredServiceSatkers = computed(() => {
  if (!selectedSliceStatus.value) return coreSatkerInfos.value
  return coreSatkerInfos.value.filter((r) => r.info.status === selectedSliceStatus.value)
})

function selectCore(code) {
  selectedCore.value = code
  selectedSliceStatus.value = ''
}

function selectService(svc) {
  selectedService.value = svc
  selectedSliceStatus.value = ''
}

function toggleSlice(status) {
  selectedSliceStatus.value = selectedSliceStatus.value === status ? '' : status
}

function statusBadgeClass(status) {
  if (status === 'Mandiri sudah masuk') return 'bg-blue-50 text-[#003D79] border border-blue-200'
  if (status === 'Masih di bank lain') return 'bg-amber-50 text-amber-800 border border-amber-200'
  return 'bg-slate-100 text-slate-600 border border-slate-200'
}

function openServiceEdit(satker) {
  const pInfo = cbm.getSatkerServiceInfo(satker, 'payroll')
  const tInfo = cbm.getSatkerServiceInfo(satker, 'tunkin')
  editingServiceSatker.value = satker
  svcForm.id = satker.id
  svcForm.institutionCode = satker.institutionCode
  svcForm.namaSatker = satker.namaSatker
  svcForm.picMandiriName = satker.picMandiriName
  svcForm.payrollBanks = [...pInfo.banks]
  svcForm.payrollVerified = pInfo.verified
  svcForm.tunkinBanks = [...tInfo.banks]
  svcForm.tunkinVerified = tInfo.verified
  svcForm.nextAction = satker.nextAction
}

function saveServiceEdit() {
  const pBanks = svcForm.payrollBanks.length ? svcForm.payrollBanks : ['Bank Lain']
  const tBanks = svcForm.tunkinBanks.length ? svcForm.tunkinBanks : ['Bank Lain']
  cbm.updateSatker(
    svcForm.id,
    {
      institutionCode: svcForm.institutionCode,
      namaSatker: svcForm.namaSatker,
      picMandiriName: svcForm.picMandiriName,
      payrollBanks: pBanks,
      payrollBank: pBanks.includes('Mandiri') ? 'Mandiri' : 'Bank Lain',
      payrollVerified: svcForm.payrollVerified,
      tunkinBanks: tBanks,
      tunkinBank: tBanks.includes('Mandiri') ? 'Mandiri' : 'Bank Lain',
      tunkinVerified: svcForm.tunkinVerified,
      nextAction: svcForm.nextAction,
    },
    auth.user?.name
  )
  ui.notify('Data layanan satker berhasil diperbarui')
  editingServiceSatker.value = null
}

const insights = [
  { title: 'Pertahankan payroll existing TNI AL', desc: 'Penetrasi sudah tinggi; fokuskan RM pada cross-selling KSM, KPR, KKB, dan Kartu Kredit.' },
  { title: 'Perluas penetrasi payroll TNI AU', desc: 'Baru 2 satker terakuisisi; jadwalkan audiensi pimpinan pada satker berpotensi tinggi.' },
  { title: 'Optimalkan cross-selling pada Mabes TNI', desc: 'Kejar gap payroll tersisa sekaligus penawaran produk kredit konsumer & Livin\'.' },
  { title: 'Identifikasi potensi DPK dari ekosistem vendor', desc: 'Tangkap aliran dana belanja modal & operasional pada vendor L1, L2, dan L3.' },
]

const topPriorities = computed(() =>
  cbm.acquisitions.filter((a) => a.status !== 'Converted').slice(0, 5)
)

function goToInstitution(code) {
  router.push({ path: '/potensi/satker', query: { institution: code } })
}

function formatNum(val) {
  return Number(val || 0).toLocaleString('id-ID')
}

function formatProductVal(val, unitType) {
  if (unitType === 'currency_miliar') return `Rp ${val} M`
  return formatNum(val)
}

function calcPct(actual, target) {
  if (!target || target <= 0) return 0
  return Number(((actual / target) * 100).toFixed(1))
}
</script>