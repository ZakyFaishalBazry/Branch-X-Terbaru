<template>
  <header class="h-16 bg-white border-b border-slate-200 px-5 flex items-center justify-between gap-4 shrink-0">
    <!-- Left Title -->
    <div class="min-w-0">
      <div class="flex items-center gap-2.5">
        <h1 class="text-[16px] font-bold text-[#0F172A] truncate">
          Cilangkap Business Management (CBM)
        </h1>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
          Data Simulasi
        </span>
      </div>
      <p class="text-[11px] text-[#64748B] truncate">
        Pemetaan Potensi, Akuisisi, dan Monitoring Bisnis Cabang
      </p>
    </div>

    <!-- Right Controls -->
    <div class="flex items-center gap-2.5 shrink-0">
      <!-- Branch Selector -->
      <div class="hidden md:flex items-center gap-1.5 px-2.5 py-1.5 rounded-[10px] border border-slate-200 bg-slate-50 text-[12px] font-medium text-[#0F172A]">
        <Building2 class="w-3.5 h-3.5 text-[#003D79]" />
        <select v-model="ui.selectedBranch" class="bg-transparent focus:outline-none cursor-pointer">
          <option value="KC Cilangkap">KC Cilangkap</option>
        </select>
      </div>

      <!-- Period Selector -->
      <div class="hidden sm:flex items-center gap-1.5 px-2.5 py-1.5 rounded-[10px] border border-slate-200 bg-slate-50 text-[12px] font-medium text-[#0F172A]">
        <Calendar class="w-3.5 h-3.5 text-[#003D79]" />
        <select v-model="ui.selectedPeriod" class="bg-transparent focus:outline-none cursor-pointer">
          <option value="Nov 2026">Nov 2026</option>
          <option value="Okt 2026">Okt 2026</option>
          <option value="Q4 2026">Q4 2026</option>
        </select>
      </div>

      <!-- Notifications -->
      <div class="relative">
        <button
          @click="showNotif = !showNotif; showProfile = false"
          class="relative p-2 rounded-[10px] border border-slate-200 hover:bg-slate-50 text-slate-600 transition"
          title="Notifikasi"
        >
          <Bell class="w-4 h-4" />
          <span
            v-if="ui.unreadCount > 0"
            class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white"
          ></span>
        </button>

        <div
          v-if="showNotif"
          class="absolute right-0 mt-2 w-80 bg-white rounded-[12px] border border-slate-200 shadow-lg z-50 overflow-hidden"
        >
          <div class="flex items-center justify-between px-4 py-2.5 border-b border-slate-100">
            <span class="text-[12px] font-semibold text-[#0F172A]">Notifikasi ({{ ui.unreadCount }})</span>
            <button @click="ui.markAllNotificationsRead()" class="text-[11px] text-[#0055D4] hover:underline">
              Tandai dibaca
            </button>
          </div>
          <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
            <div v-for="n in ui.notifications" :key="n.id" class="px-4 py-2.5 hover:bg-slate-50">
              <div class="flex items-center justify-between gap-2">
                <span class="text-[12px] font-semibold text-[#0F172A]">{{ n.title }}</span>
                <span class="text-[10px] text-slate-400">{{ n.time }}</span>
              </div>
              <p class="text-[11px] text-[#64748B] mt-0.5">{{ n.message }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Profile Dropdown -->
      <div class="relative">
        <button
          @click="showProfile = !showProfile; showNotif = false"
          class="flex items-center gap-2 pl-1.5 pr-2 py-1 rounded-[10px] hover:bg-slate-50 border border-transparent hover:border-slate-200 transition"
        >
          <div class="w-8 h-8 rounded-full bg-[#003D79] text-white text-[12px] font-bold flex items-center justify-center">
            {{ auth.user?.initials || 'ZF' }}
          </div>
          <div class="hidden md:block text-left leading-tight">
            <p class="text-[12px] font-semibold text-[#0F172A]">{{ auth.user?.name }}</p>
            <p class="text-[10px] text-[#64748B]">{{ auth.user?.roleLabel }}</p>
          </div>
          <ChevronDown class="w-3.5 h-3.5 text-slate-400" />
        </button>

        <div
          v-if="showProfile"
          class="absolute right-0 mt-2 w-60 bg-white rounded-[12px] border border-slate-200 shadow-lg z-50 py-1.5"
        >
          <div class="px-3.5 py-2 border-b border-slate-100">
            <p class="text-[12px] font-semibold text-[#0F172A]">{{ auth.user?.name }}</p>
            <p class="text-[11px] text-[#64748B]">{{ auth.user?.jabatan }}</p>
          </div>
          <div class="px-3.5 py-1.5">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1">
              Simulasi Ganti Role
            </p>
            <button
              v-for="u in demoRoles"
              :key="u.id"
              @click="switchRole(u.id)"
              class="w-full text-left px-2 py-1 rounded text-[11px] flex items-center justify-between hover:bg-slate-50"
              :class="auth.user?.id === u.id ? 'text-[#0055D4] font-semibold bg-blue-50/60' : 'text-slate-600'"
            >
              <span>{{ u.roleLabel }}</span>
              <span class="text-[10px] text-slate-400">{{ u.initials }}</span>
            </button>
          </div>
          <div class="border-t border-slate-100 mt-1 pt-1 px-2">
            <button
              @click="handleLogout"
              class="w-full flex items-center gap-2 px-2 py-1.5 rounded text-[12px] text-rose-600 hover:bg-rose-50"
            >
              <LogOut class="w-3.5 h-3.5" />
              Keluar
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { Building2, Calendar, Bell, ChevronDown, LogOut } from '@lucide/vue'
import { useUiStore } from '@/stores/ui'
import { useAuthStore } from '@/stores/auth'

const ui = useUiStore()
const auth = useAuthStore()
const router = useRouter()

const showNotif = ref(false)
const showProfile = ref(false)

const demoRoles = computed(() =>
  auth.usersList.filter((u) => [1, 2, 5, 6].includes(u.id))
)

function switchRole(id) {
  auth.switchRoleQuick(id)
  showProfile.value = false
  ui.notify(`Beralih ke akun ${auth.user?.roleLabel} (${auth.user?.name})`)
  if (router.currentRoute.value.path === '/pengaturan' && !auth.canAccessSettings) {
    router.push('/dashboard')
  }
}

function handleLogout() {
  auth.logout()
  showProfile.value = false
  router.push('/login')
}
</script>
