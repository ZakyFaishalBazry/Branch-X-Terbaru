<template>
  <div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h2 class="text-[18px] font-bold text-[#0F172A]">Pengaturan Sistem (Administrator)</h2>
        <p class="text-[12px] text-[#64748B]">Manajemen pengguna, ketersediaan operasional, hak akses, dan audit log.</p>
      </div>
      <button @click="resetSim" class="px-3.5 py-2 rounded-[10px] border border-rose-200 bg-rose-50 text-rose-700 text-[12px] font-semibold hover:bg-rose-100">
        Reset Data Simulasi
      </button>
    </div>

    <!-- User Management & Operational Availability -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      <div class="min-w-0 bg-white rounded-[12px] border border-slate-200 p-5">
        <h3 class="text-[14px] font-bold text-[#0F172A] mb-3">Manajemen Pengguna &amp; Ketersediaan Operasional</h3>
        <div class="divide-y divide-slate-100 text-[12px]">
          <div v-for="u in auth.usersList" :key="u.id" class="py-2.5 flex items-center justify-between gap-2">
            <div>
              <p class="font-semibold text-[#0F172A]">{{ u.name }} <span class="text-[11px] text-[#64748B]">({{ u.roleLabel }})</span></p>
              <p class="text-[11px] text-[#64748B]">{{ u.email }}</p>
            </div>
            <button
              v-if="u.role === 'teller_cs'"
              @click="auth.toggleOperationalAvailability(u.id)"
              class="px-2.5 py-1 rounded-full text-[11px] font-semibold border"
              :class="u.operationalAvailable ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200'"
            >
              {{ u.operationalAvailable ? 'Tersedia Penugasan' : 'Jaga Counter' }}
            </button>
            <span v-else class="text-[11px] text-emerald-600 font-semibold">Aktif</span>
          </div>
        </div>
      </div>

      <!-- Audit Log -->
      <div class="min-w-0 bg-white rounded-[12px] border border-slate-200 p-5">
        <h3 class="text-[14px] font-bold text-[#0F172A] mb-3">Audit Log Aktivitas Sistem</h3>
        <div class="max-h-64 overflow-y-auto divide-y divide-slate-100 text-[12px]">
          <div v-for="log in cbm.auditLogs" :key="log.id" class="py-2">
            <div class="flex items-center justify-between text-[11px]">
              <span class="font-bold text-[#003D79]">{{ log.action }}</span>
              <span class="text-slate-400">{{ log.timestamp }}</span>
            </div>
            <p class="text-[#0F172A] mt-0.5">{{ log.detail }}</p>
            <p class="text-[10px] text-[#64748B]">Oleh: {{ log.user }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useCbmStore } from '@/stores/cbm'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'

const cbm = useCbmStore()
const auth = useAuthStore()
const ui = useUiStore()

const editableProducts = ref(cbm.products.map((p) => ({ ...p })))
const totalWeight = computed(() => editableProducts.value.reduce((s, p) => s + (Number(p.weightPercent) || 0), 0))

function calcPct(actual, target) {
  if (!target || target <= 0) return 0
  return Number(((actual / target) * 100).toFixed(1))
}

function saveProduct(p, silent = false) {
  if (p.target < 0 || p.actual < 0 || p.weightPercent < 0 || p.weightPercent > 100) {
    if (!silent) ui.notify('Nilai target, realisasi, atau bobot tidak valid', 'error')
    return
  }
  cbm.updateProductConfig(p.id, p.target, p.actual, p.weightPercent, auth.user?.name)
  if (!silent) ui.notify(`Konfigurasi ${p.name} disimpan`)
}

function saveAllProducts() {
  if (totalWeight.value !== 100) {
    ui.notify(`Total bobot saat ini ${totalWeight.value}%. Sesuaikan hingga 100% sebelum menyimpan semua.`, 'error')
    return
  }
  for (const p of editableProducts.value) {
    cbm.updateProductConfig(p.id, p.target, p.actual, p.weightPercent, auth.user?.name)
  }
  ui.notify('Seluruh konfigurasi target, realisasi, dan bobot berhasil disimpan')
}

function resetSim() {
  cbm.resetSimulationData()
  editableProducts.value = cbm.products.map((p) => ({ ...p }))
  ui.notify('Seluruh data simulasi berhasil direset ke kondisi awal')
}
</script>
