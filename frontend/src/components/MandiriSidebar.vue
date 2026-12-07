<template>
  <aside
    class="relative flex flex-col bg-[#00254D] text-white transition-all duration-200 shrink-0 select-none overflow-hidden"
    :style="{ width: collapsed ? '64px' : '200px' }"
  >
    <!-- Top Brand & Toggle -->
    <div class="flex items-center justify-between px-3.5 h-16 border-b border-white/10">
      <div v-if="!collapsed" class="flex flex-col leading-none">
        <!-- Bank Mandiri Stylized Logo -->
        <div class="flex items-center gap-1.5">
          <svg class="w-5 h-3.5 shrink-0" viewBox="0 0 36 18" fill="none">
            <path d="M2 14C8 4 16 14 24 4C28 0 32 3 34 6" stroke="#FFCA08" stroke-width="3.2" stroke-linecap="round"/>
            <path d="M2 16C9 8 17 16 25 8C29 4 32 6 34 8" stroke="#38BDF8" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <span class="text-base font-bold tracking-tight text-white">mandiri</span>
        </div>
        <span class="text-[10px] text-sky-200/80 mt-0.5 tracking-wide">KC Cilangkap</span>
      </div>
      <div v-else class="mx-auto">
        <svg class="w-6 h-4" viewBox="0 0 36 18" fill="none">
          <path d="M2 14C8 4 16 14 24 4C28 0 32 3 34 6" stroke="#FFCA08" stroke-width="3.5" stroke-linecap="round"/>
        </svg>
      </div>

      <button
        v-if="!collapsed"
        @click="ui.toggleSidebar()"
        class="p-1 rounded-md text-sky-200 hover:text-white hover:bg-white/10 transition"
        title="Ciutkan Sidebar"
      >
        <PanelLeftClose class="w-4 h-4" />
      </button>
    </div>

    <button
      v-if="collapsed"
      @click="ui.toggleSidebar()"
      class="mx-auto mt-2 p-1.5 rounded-md text-sky-200 hover:text-white hover:bg-white/10 transition"
      title="Lebarkan Sidebar"
    >
      <PanelLeftOpen class="w-4 h-4" />
    </button>

    <!-- 5 Main Navigation Menus -->
    <nav class="flex-1 px-2 py-3 space-y-1 overflow-y-auto">
      <!-- 1. Dashboard -->
      <router-link
        to="/dashboard"
        class="group relative flex items-center gap-2.5 px-2.5 py-2 rounded-[10px] text-[13px] font-medium transition-colors"
        :class="isActive('/dashboard') ? 'bg-[#0055D4] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white'"
        :title="collapsed ? 'Dashboard' : ''"
      >
        <span v-if="isActive('/dashboard')" class="absolute left-0 top-2 bottom-2 w-1 rounded-r bg-[#FFCA08]"></span>
        <LayoutDashboard class="w-4 h-4 shrink-0" />
        <span v-if="!collapsed" class="truncate">Dashboard</span>
      </router-link>

      <!-- 2. Data Potensi (Submenu) -->
      <div>
        <button
          @click="toggleGroup('potensi')"
          class="w-full group relative flex items-center justify-between px-2.5 py-2 rounded-[10px] text-[13px] font-medium transition-colors"
          :class="isGroupActive('/potensi') ? 'bg-[#0055D4] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white'"
          :title="collapsed ? 'Data Potensi' : ''"
        >
          <span v-if="isGroupActive('/potensi')" class="absolute left-0 top-2 bottom-2 w-1 rounded-r bg-[#FFCA08]"></span>
          <div class="flex items-center gap-2.5 min-w-0">
            <Layers class="w-4 h-4 shrink-0" />
            <span v-if="!collapsed" class="truncate">Data Potensi</span>
          </div>
          <ChevronDown
            v-if="!collapsed"
            class="w-3.5 h-3.5 transition-transform"
            :class="{ 'rotate-180': openGroups.potensi }"
          />
        </button>

        <div v-if="!collapsed && openGroups.potensi" class="mt-1 ml-3 pl-3 border-l border-white/15 space-y-0.5">
          <router-link
            to="/potensi/satker"
            class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-[12px] transition"
            :class="isActive('/potensi/satker') ? 'text-[#FFCA08] font-semibold bg-white/10' : 'text-slate-300 hover:text-white'"
          >
            <span class="w-1.5 h-1.5 rounded-full" :class="isActive('/potensi/satker') ? 'bg-[#FFCA08]' : 'bg-slate-400'"></span>
            Satker &amp; Payroll
          </router-link>
          <router-link
            to="/potensi/vendor"
            class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-[12px] transition"
            :class="isActive('/potensi/vendor') ? 'text-[#FFCA08] font-semibold bg-white/10' : 'text-slate-300 hover:text-white'"
          >
            <span class="w-1.5 h-1.5 rounded-full" :class="isActive('/potensi/vendor') ? 'bg-[#FFCA08]' : 'bg-slate-400'"></span>
            Vendor
          </router-link>
          <router-link
            to="/potensi/area-bisnis"
            class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-[12px] transition"
            :class="isActive('/potensi/area-bisnis') ? 'text-[#FFCA08] font-semibold bg-white/10' : 'text-slate-300 hover:text-white'"
          >
            <span class="w-1.5 h-1.5 rounded-full" :class="isActive('/potensi/area-bisnis') ? 'bg-[#FFCA08]' : 'bg-slate-400'"></span>
            Area Bisnis
          </router-link>
        </div>
      </div>

      <!-- 3. Monitoring Visit -->
      <router-link
        to="/monitoring/visit"
        class="group relative flex items-center gap-2.5 px-2.5 py-2 rounded-[10px] text-[13px] font-medium transition-colors"
        :class="isGroupActive('/monitoring') ? 'bg-[#0055D4] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white'"
        :title="collapsed ? 'Monitoring Visit' : ''"
      >
        <span v-if="isGroupActive('/monitoring')" class="absolute left-0 top-2 bottom-2 w-1 rounded-r bg-[#FFCA08]"></span>
        <TrendingUp class="w-4 h-4 shrink-0" />
        <span v-if="!collapsed" class="truncate">Monitoring Visit</span>
      </router-link>
      <!-- 5. Pengaturan (Admin Only) -->
      <router-link
        v-if="auth.canAccessSettings"
        to="/pengaturan"
        class="group relative flex items-center gap-2.5 px-2.5 py-2 rounded-[10px] text-[13px] font-medium transition-colors"
        :class="isActive('/pengaturan') ? 'bg-[#0055D4] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white'"
        :title="collapsed ? 'Pengaturan' : ''"
      >
        <span v-if="isActive('/pengaturan')" class="absolute left-0 top-2 bottom-2 w-1 rounded-r bg-[#FFCA08]"></span>
        <Settings class="w-4 h-4 shrink-0" />
        <span v-if="!collapsed" class="truncate">Pengaturan</span>
      </router-link>
    </nav>

    <!-- Bottom KC Cilangkap Identity + Subtle Blue-Yellow Mandiri Wave Ornament -->
    <div class="relative mt-auto pt-4 pb-3 px-3 border-t border-white/10 overflow-hidden">
      <div v-if="!collapsed" class="relative z-10">
        <p class="text-[11px] font-semibold text-white">Bank Mandiri</p>
        <p class="text-[10px] text-sky-200/80">KC Cilangkap • Jakarta Timur</p>
      </div>
      <div v-else class="relative z-10 text-center text-[10px] font-bold text-[#FFCA08]">
        KC
      </div>
      <svg class="absolute bottom-0 left-0 w-full h-10 opacity-45 pointer-events-none" viewBox="0 0 200 40" preserveAspectRatio="none">
        <path d="M0,32 C50,10 120,38 200,14 L200,40 L0,40 Z" fill="#0055D4" />
        <path d="M0,36 C65,18 135,40 200,22 L200,40 L0,40 Z" fill="#FFCA08" fill-opacity="0.7" />
      </svg>
    </div>
  </aside>
</template>

<script setup>
import { computed, reactive, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import {
  LayoutDashboard,
  Layers,
  TrendingUp,
  FileBarChart2,
  Settings,
  ChevronDown,
  PanelLeftClose,
  PanelLeftOpen,
} from '@lucide/vue'
import { useUiStore } from '@/stores/ui'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const router = useRouter()
const ui = useUiStore()
const auth = useAuthStore()

const collapsed = computed(() => ui.sidebarCollapsed)

const openGroups = reactive({
  potensi: route.path.startsWith('/potensi'),
  monitoring: route.path.startsWith('/monitoring'),
})

watch(
  () => route.path,
  (p) => {
    if (p.startsWith('/potensi')) openGroups.potensi = true
    if (p.startsWith('/monitoring')) openGroups.monitoring = true
  }
)

function toggleGroup(group) {
  if (collapsed.value) {
    ui.toggleSidebar()
    openGroups[group] = true
    return
  }
  openGroups[group] = !openGroups[group]
  if (group === 'potensi' && !route.path.startsWith('/potensi')) {
    router.push('/potensi/satker')
  }
  if (group === 'monitoring' && !route.path.startsWith('/monitoring')) {
    router.push('/monitoring/progress')
  }
}

function isActive(path) {
  return route.path === path || (path !== '/dashboard' && route.path.startsWith(path + '/'))
}

function isGroupActive(prefix) {
  return route.path.startsWith(prefix)
}
</script>
