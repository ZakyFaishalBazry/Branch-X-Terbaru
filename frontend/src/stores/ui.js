import { defineStore } from 'pinia'
import { INITIAL_NOTIFICATIONS } from '@/data/simulationData'

export const useUiStore = defineStore('ui', {
  state: () => ({
    sidebarCollapsed: localStorage.getItem('cbm_sidebar_collapsed') === 'true',
    selectedBranch: 'KC Cilangkap',
    selectedPeriod: 'Nov 2026',
    notifications: INITIAL_NOTIFICATIONS,
    toasts: [],
  }),
  getters: {
    unreadCount: (state) => state.notifications.filter((n) => !n.read).length,
  },
  actions: {
    toggleSidebar() {
      this.sidebarCollapsed = !this.sidebarCollapsed
      localStorage.setItem('cbm_sidebar_collapsed', String(this.sidebarCollapsed))
    },
    markAllNotificationsRead() {
      this.notifications.forEach((n) => {
        n.read = true
      })
    },
    notify(message, type = 'success') {
      const id = Date.now() + Math.random()
      this.toasts.push({ id, message, type })
      setTimeout(() => {
        this.toasts = this.toasts.filter((t) => t.id !== id)
      }, 3500)
    },
  },
})
