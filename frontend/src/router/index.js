import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

import AppLayout from '@/layouts/AppLayout.vue'
import LoginPage from '@/pages/LoginPage.vue'
import DashboardPage from '@/pages/DashboardPage.vue'
import SatkerPayrollPage from '@/pages/SatkerPayrollPage.vue'
import SatkerDetailPage from '@/pages/SatkerDetailPage.vue'
import VendorPage from '@/pages/VendorPage.vue'
import VendorDetailPage from '@/pages/VendorDetailPage.vue'
import AreaBisnisPage from '@/pages/AreaBisnisPage.vue'
import AreaBisnisDetailPage from '@/pages/AreaBisnisDetailPage.vue'
import MonitoringVisitPage from '@/pages/MonitoringVisitPage.vue'
import LaporanPage from '@/pages/LaporanPage.vue'
import PengaturanPage from '@/pages/PengaturanPage.vue'

const routes = [
  { path: '/login', name: 'login', component: LoginPage, meta: { public: true } },
  {
    path: '/',
    component: AppLayout,
    redirect: '/dashboard',
    children: [
      { path: 'dashboard', name: 'dashboard', component: DashboardPage },
      { path: 'potensi/satker', name: 'satker-payroll', component: SatkerPayrollPage },
      { path: 'potensi/satker/:id', name: 'satker-detail', component: SatkerDetailPage },
      { path: 'potensi/vendor', name: 'vendor', component: VendorPage },
      { path: 'potensi/vendor/:id', name: 'vendor-detail', component: VendorDetailPage },
      { path: 'potensi/area-bisnis', name: 'area-bisnis', component: AreaBisnisPage },
      { path: 'potensi/area-bisnis/:id', name: 'area-bisnis-detail', component: AreaBisnisDetailPage },
      { path: 'monitoring/visit', name: 'monitoring-visit', component: MonitoringVisitPage },
      { path: 'monitoring/progress', redirect: '/monitoring/visit' },
      { path: 'monitoring/aktivitas', redirect: '/monitoring/visit' },
      {
        path: 'laporan',
        name: 'laporan',
        component: LaporanPage,
        meta: { roles: ['kepala_cabang', 'rm_sales', 'administrator'] },
      },
      {
        path: 'pengaturan',
        name: 'pengaturan',
        component: PengaturanPage,
        meta: { roles: ['administrator'] },
      },
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to) => {
  const auth = useAuthStore()
  if (!to.meta.public && !auth.isAuthenticated) {
    return '/login'
  }
  if (to.meta.roles && !to.meta.roles.includes(auth.role)) {
    return '/dashboard'
  }
})

export default router
