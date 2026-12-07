<template>
  <div class="min-h-screen bg-[#00254D] flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Subtle Mandiri Wave Ornament -->
    <svg class="absolute bottom-0 left-0 w-full h-48 opacity-30 pointer-events-none" viewBox="0 0 1440 200" preserveAspectRatio="none">
      <path d="M0,140 C360,40 900,190 1440,60 L1440,200 L0,200 Z" fill="#0055D4" />
      <path d="M0,170 C420,90 1000,200 1440,110 L1440,200 L0,200 Z" fill="#FFCA08" fill-opacity="0.6" />
    </svg>

    <div class="relative z-10 w-full max-w-md bg-white rounded-[12px] shadow-xl border border-slate-200 p-7">
      <div class="flex items-center justify-between mb-5">
        <div>
          <div class="flex items-center gap-2">
            <svg class="w-6 h-4" viewBox="0 0 36 18" fill="none">
              <path d="M2 14C8 4 16 14 24 4C28 0 32 3 34 6" stroke="#FFCA08" stroke-width="3.2" stroke-linecap="round"/>
              <path d="M2 16C9 8 17 16 25 8C29 4 32 6 34 8" stroke="#0055D4" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span class="text-lg font-bold text-[#003D79]">mandiri</span>
          </div>
          <h1 class="text-[18px] font-bold text-[#0F172A] mt-2">Cilangkap Business Management</h1>
          <p class="text-[12px] text-[#64748B]">KC Cilangkap • Masuk ke Sistem Prototipe</p>
        </div>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
          Data Simulasi
        </span>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-4">
        <div>
          <label class="block text-[12px] font-semibold text-[#0F172A] mb-1">Email Pegawai (Simulasi)</label>
          <input
            v-model="email"
            type="email"
            required
            class="w-full px-3 py-2 rounded-[10px] border border-slate-200 text-[13px] focus:outline-none focus:border-[#0055D4]"
            placeholder="kacab@mandiricilangkap.sim"
          />
        </div>
        <div>
          <label class="block text-[12px] font-semibold text-[#0F172A] mb-1">Password</label>
          <input
            v-model="password"
            type="password"
            required
            class="w-full px-3 py-2 rounded-[10px] border border-slate-200 text-[13px] focus:outline-none focus:border-[#0055D4]"
            placeholder="••••••••"
          />
        </div>

        <p v-if="errorMsg" class="text-[12px] text-rose-600 bg-rose-50 border border-rose-200 rounded-lg px-3 py-2">
          {{ errorMsg }}
        </p>

        <button
          type="submit"
          class="w-full py-2.5 rounded-[10px] bg-[#003D79] hover:bg-[#0055D4] text-white text-[13px] font-semibold transition"
        >
          Masuk ke Dashboard
        </button>
      </form>

      <div class="mt-5 pt-4 border-t border-slate-100">
        <p class="text-[11px] font-semibold text-[#64748B] mb-2">Akses Cepat Akun Simulasi:</p>
        <div class="grid grid-cols-2 gap-1.5">
          <button
            v-for="u in quickAccounts"
            :key="u.email"
            type="button"
            @click="fillAndLogin(u.email)"
            class="text-left px-2.5 py-1.5 rounded-lg border border-slate-200 hover:border-[#0055D4] hover:bg-blue-50/40 transition"
          >
            <p class="text-[11px] font-semibold text-[#0F172A]">{{ u.roleLabel }}</p>
            <p class="text-[10px] text-[#64748B] truncate">{{ u.name }}</p>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()

const email = ref('kacab@mandiricilangkap.sim')
const password = ref('Mandiri2026!')
const errorMsg = ref('')

const quickAccounts = auth.usersList.filter((u) => [1, 2, 5, 6].includes(u.id))

function handleLogin() {
  errorMsg.value = ''
  try {
    auth.login(email.value, password.value)
    router.push('/dashboard')
  } catch (err) {
    errorMsg.value = err.message
  }
}

function fillAndLogin(e) {
  email.value = e
  password.value = 'Mandiri2026!'
  handleLogin()
}
</script>
