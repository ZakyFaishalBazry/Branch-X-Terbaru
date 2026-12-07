import { defineStore } from 'pinia'
import { SIMULATION_USERS } from '@/data/simulationData'

const ROLE_PERMISSIONS = {
  kepala_cabang: ['dashboard', 'potensi', 'monitoring', 'aktivitas', 'laporan', 'assign_priority'],
  rm_sales: ['dashboard', 'potensi', 'monitoring', 'aktivitas', 'laporan'],
  teller_cs: ['dashboard', 'potensi_view', 'potensi_add', 'aktivitas'],
  administrator: ['dashboard', 'potensi', 'monitoring', 'aktivitas', 'laporan', 'pengaturan', 'assign_priority'],
}

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('cbm_user') || 'null') || SIMULATION_USERS[0],
    token: localStorage.getItem('cbm_token') || 'sim-token-default',
    usersList: JSON.parse(localStorage.getItem('cbm_users_list') || 'null') || SIMULATION_USERS,
  }),
  getters: {
    isAuthenticated: (state) => !!state.user && !!state.token,
    role: (state) => state.user?.role || 'kepala_cabang',
    isAdmin: (state) => state.user?.role === 'administrator',
    canAccessSettings: (state) => state.user?.role === 'administrator',
    canViewReports: (state) => ['kepala_cabang', 'rm_sales', 'administrator'].includes(state.user?.role),
    canImportExport: (state) => ['kepala_cabang', 'rm_sales', 'administrator'].includes(state.user?.role),
    hasPermission: (state) => (perm) => {
      const perms = ROLE_PERMISSIONS[state.user?.role] || []
      return perms.includes(perm)
    },
  },
  actions: {
    login(email, password) {
      const found = this.usersList.find(
        (u) => u.email.toLowerCase() === email.toLowerCase() && u.isActive
      )
      if (!found || password !== 'Mandiri2026!') {
        throw new Error('Email atau password tidak valid (gunakan password simulasi: Mandiri2026!).')
      }
      this.user = found
      this.token = 'sim-token-' + found.id
      localStorage.setItem('cbm_user', JSON.stringify(found))
      localStorage.setItem('cbm_token', this.token)
      return found
    },
    switchRoleQuick(userId) {
      const found = this.usersList.find((u) => u.id === userId)
      if (found) {
        this.user = found
        this.token = 'sim-token-' + found.id
        localStorage.setItem('cbm_user', JSON.stringify(found))
        localStorage.setItem('cbm_token', this.token)
      }
    },
    logout() {
      this.user = null
      this.token = null
      localStorage.removeItem('cbm_user')
      localStorage.removeItem('cbm_token')
    },
    toggleOperationalAvailability(userId) {
      const u = this.usersList.find((x) => x.id === userId)
      if (u) {
        u.operationalAvailable = !u.operationalAvailable
        localStorage.setItem('cbm_users_list', JSON.stringify(this.usersList))
      }
    },
  },
})
