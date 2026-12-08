import { defineStore } from 'pinia'
import {
  INSTITUTIONS,
  CORE_BANK_ALLOCATIONS,
  INITIAL_PRODUCTS,
  INITIAL_SATKERS,
  INITIAL_VENDORS,
  INITIAL_BUSINESS_AREAS,
  INITIAL_ACQUISITIONS,
  INITIAL_ACTIVITIES,
} from '@/data/simulationData'

function loadState(key, fallback) {
  try {
    const raw = localStorage.getItem(key)
    return raw ? JSON.parse(raw) : JSON.parse(JSON.stringify(fallback))
  } catch {
    return JSON.parse(JSON.stringify(fallback))
  }
}

export const useCbmStore = defineStore('cbm', {
  state: () => ({
    institutions: INSTITUTIONS,
    coreBankAllocations: CORE_BANK_ALLOCATIONS,
    products: loadState('cbm_products', INITIAL_PRODUCTS),
    satkers: loadState('cbm_satkers', INITIAL_SATKERS),
    vendors: loadState('cbm_vendors', INITIAL_VENDORS),
    isLoadingVendors: false,
    businessAreas: loadState('cbm_business_areas', INITIAL_BUSINESS_AREAS),
    acquisitions: loadState('cbm_acquisitions', INITIAL_ACQUISITIONS),
    activities: loadState('cbm_activities', INITIAL_ACTIVITIES),
    auditLogs: loadState('cbm_audit_logs', [
      { id: 1, timestamp: '2026-11-30 09:15', user: 'Admin CBM', action: 'UPDATE_WEIGHT', detail: 'Konfigurasi bobot produk KSM (15%) — menunggu validasi internal' },
      { id: 2, timestamp: '2026-11-29 14:40', user: 'Rizky Maulana', action: 'UPDATE_SATKER', detail: 'Memperbarui next action Satker TNI AU — Dinas Operasi & Latihan' },
    ]),
  }),

  getters: {
    // Konsistensi data satker across Dashboard & Satker & Payroll
    totalSatker: (state) => state.satkers.length,
    totalPersonel: (state) => state.satkers.reduce((sum, s) => sum + (Number(s.jumlahPersonel) || 0), 0),
    existingPayroll: (state) =>
      state.satkers.reduce((sum, s) => {
        if ((s.payrollBank || 'Mandiri') === 'Mandiri') return sum + (Number(s.jumlahPersonel) || 0)
        return sum
      }, 0),
    potensiPayrollBaru() {
      return Math.max(0, this.totalPersonel - this.existingPayroll)
    },
    payrollPenetrationPct() {
      if (this.totalPersonel <= 0) return 0
      return Number(((this.existingPayroll / this.totalPersonel) * 100).toFixed(1))
    },
    totalPotensiDpkMiliar: (state) => {
      const satkerDpk = state.satkers.reduce((sum, s) => sum + (Number(s.estimasiDpkMiliar) || 0), 0)
      const vendorDpk = state.vendors.reduce((sum, v) => sum + (Number(v.estimasiDpkMiliar) || 0), 0)
      return Number((satkerDpk + vendorDpk).toFixed(1))
    },
    givStats: (state) => {
      const total = state.satkers.length
      const lengkap = state.satkers.filter((s) => s.givAvailable && s.picSatker?.statusHubungan !== 'Belum Ada PIC').length
      const belumTersedia = state.satkers.filter((s) => !s.givAvailable).length
      const perluPembaruan = Math.max(0, total - lengkap - belumTersedia)
      const pct = total > 0 ? Number(((lengkap / total) * 100).toFixed(1)) : 0
      return { total, lengkap, perluPembaruan, belumTersedia, pct }
    },
    institutionSummaries: (state) => {
      return state.institutions.map((inst) => {
        const list = state.satkers.filter((s) => s.institutionCode === inst.code)
        const totalPersonel = list.reduce((sum, s) => sum + (Number(s.jumlahPersonel) || 0), 0)
        const existingPayroll = list.reduce(
          (sum, s) => sum + ((s.payrollBank || 'Mandiri') === 'Mandiri' ? (Number(s.jumlahPersonel) || 0) : 0),
          0
        )
        const existingTunkin = list.reduce(
          (sum, s) => sum + ((s.tunkinBanks?.includes('Mandiri') || s.tunkinBank === 'Mandiri') ? (Number(s.jumlahPersonel) || 0) : 0),
          0
        )
        const potensiPayrollBaru = Math.max(0, totalPersonel - existingPayroll)
        const penetrasiPct = totalPersonel > 0 ? Number(((existingPayroll / totalPersonel) * 100).toFixed(1)) : 0
        const tunkinPct = totalPersonel > 0 ? Number(((existingTunkin / totalPersonel) * 100).toFixed(1)) : 0
        const potensiDpk = Number(list.reduce((sum, s) => sum + (Number(s.estimasiDpkMiliar) || 0), 0).toFixed(1))
        return {
          ...inst,
          totalSatker: list.length,
          totalPersonel,
          existingPayroll,
          existingTunkin,
          potensiPayrollBaru,
          penetrasiPct,
          tunkinPct,
          potensiDpk,
        }
      })
    },
    vendorMatraSummaries: (state) => {
      const inferMatras = (v) => {
        if (Array.isArray(v.matraCodes) && v.matraCodes.length) return v.matraCodes
        const sn = (v.satkerName || '').toLowerCase()
        if (sn.includes('tni al')) return ['TNI_AL']
        if (sn.includes('tni au')) return ['TNI_AU']
        return ['MABES_TNI']
      }
      return state.institutions.map((inst) => {
        const list = state.vendors.filter((v) => inferMatras(v).includes(inst.code))
        const newCount = list.filter((v) => v.isNew).length
        const potensiDpk = Number(list.reduce((sum, v) => sum + (Number(v.estimasiDpkMiliar) || 0), 0).toFixed(1))
        return {
          ...inst,
          totalVendor: list.length,
          newCount,
          potensiDpk,
        }
      })
    },
    acquisitionStats: (state) => {
      const total = state.acquisitions.length
      const converted = state.acquisitions.filter((a) => a.status === 'Converted').length
      const onProgress = state.acquisitions.filter((a) => ['On Progress', 'On Track'].includes(a.status)).length
      const followUp = state.acquisitions.filter((a) => a.status === 'Follow Up').length
      const conversionRate = total > 0 ? Number(((converted / total) * 100).toFixed(1)) : 0
      return { total, converted, onProgress, followUp, conversionRate }
    },
    // Estimasi kontribusi berbasis bobot & batas skor maksimal (bukan skor resmi Mandiri Melesat)
    estimatedMelesatPct: (state) => {
      let weightedSum = 0
      let totalWeight = 0
      for (const p of state.products) {
        if (p.target > 0) {
          const cap = p.maxScoreCap || 100
          const pct = Math.min(cap, (p.actual / p.target) * 100)
          weightedSum += pct * p.weightPercent
          totalWeight += p.weightPercent
        }
      }
      if (totalWeight <= 0) return 0
      return Number((weightedSum / totalWeight).toFixed(1))
    },
    productScoreHeadroom: (state) => {
      return state.products.map((p) => {
        const cap = p.maxScoreCap || 100
        const rawPct = p.target > 0 ? (p.actual / p.target) * 100 : 0
        const cappedPct = Math.min(cap, rawPct)
        const headroomPct = Math.max(0, cap - rawPct)
        const maxTotalScoreGain = Number(((headroomPct * p.weightPercent) / 100).toFixed(2))
        return {
          ...p,
          rawPct: Number(rawPct.toFixed(1)),
          cappedPct: Number(cappedPct.toFixed(1)),
          isCapped: rawPct >= cap,
          maxTotalScoreGain,
        }
      })
    },

    productDailyDelta: (state) => {
      return state.products.map((p) => {
        const cap = p.maxScoreCap || 100
        const scoreContrib = (val) =>
          Math.min(cap, p.target > 0 ? (val / p.target) * 100 : 0) * p.weightPercent / 100

        const scoreToday = scoreContrib(p.actual)
        const prev = p.actualPrev ?? p.actual
        const scorePrev = scoreContrib(prev)
        const rawPct = p.target > 0 ? (p.actual / p.target) * 100 : 0
        const isCapped = rawPct >= cap
        // Jika prev juga sudah melebihi cap, tambahan poin = 0
        const rawPctPrev = p.target > 0 ? (prev / p.target) * 100 : 0
        const bothCapped = isCapped && rawPctPrev >= cap
        const deltaScore = bothCapped ? 0 : Number((scoreToday - scorePrev).toFixed(3))
        const deltaActual = Number((p.actual - prev).toFixed(3))

        return {
          ...p,
          actualPrev: prev,
          deltaActual,
          deltaScore,
          isCapped,
          scoreToday: Number(scoreToday.toFixed(3)),
          scorePrev: Number(scorePrev.toFixed(3)),
          rawPct: Number(rawPct.toFixed(1)),
          cappedPct: Number(Math.min(cap, rawPct).toFixed(1)),
          maxTotalScoreGain: Number((Math.max(0, cap - rawPct) * p.weightPercent / 100).toFixed(2)),
        }
      })
    },
  },

  actions: {
    getSatkerVisitStatus(satker, refDate = new Date()) {
      const isNonPayroll = (satker.payrollBank || 'Mandiri') !== 'Mandiri'
      const lastVisit = satker.lastVisitAt || null
      const now = refDate instanceof Date ? refDate : new Date(refDate)
      const currentMonth = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`
      const history = Array.isArray(satker.visitHistory) ? satker.visitHistory : []
      const visitedThisMonth =
        history.some((h) => h.timestamp && h.timestamp.slice(0, 7) === currentMonth) ||
        Boolean(lastVisit && lastVisit.slice(0, 7) === currentMonth)

      let diffDays = null
      if (lastVisit) {
        const visitDate = new Date(lastVisit.replace(' ', 'T'))
        const todayMidnight = new Date(now.getFullYear(), now.getMonth(), now.getDate())
        const visitMidnight = new Date(visitDate.getFullYear(), visitDate.getMonth(), visitDate.getDate())
        diffDays = Math.round((todayMidnight - visitMidnight) / (1000 * 60 * 60 * 24))
      }

      // Siklus Due Diligence 3 Bulan:
      // Hijau: < 31 hari terakhir
      // Kuning: 31 - 90 hari lalu (butuh kunjungan ulang)
      // Merah: belum pernah dikunjungi atau > 90 hari lalu (untuk Payroll Mandiri)
      // Abu-abu: Satker Non-Payroll (jika belum dikunjungi dalam 30 hari terakhir)
      if (diffDays !== null && diffDays <= 30) {
        return { color: 'green', label: 'Sudah Dikunjungi (< 1 Bln)', diffDays, visitedThisMonth, isNonPayroll }
      }
      if (isNonPayroll) {
        return { color: 'gray', label: 'Non-Payroll (Prospek)', diffDays, visitedThisMonth, isNonPayroll }
      }
      if (diffDays !== null && diffDays <= 90) {
        return { color: 'yellow', label: 'Perlu Kunjungan Ulang (1–3 Bln)', diffDays, visitedThisMonth, isNonPayroll }
      }
      return { color: 'red', label: diffDays === null ? 'Belum Pernah Dikunjungi' : 'Prioritas Tinggi (> 3 Bln)', diffDays, visitedThisMonth, isNonPayroll }
    },
    recordSatkerVisit(satkerId, userName = 'Admin CBM', notes = '') {
      const idx = this.satkers.findIndex((s) => s.id === Number(satkerId))
      if (idx === -1) return null
      const current = this.satkers[idx]
      const prevLastVisitAt = current.lastVisitAt || null
      const now = new Date()
      const pad = (n) => String(n).padStart(2, '0')
      const timestamp = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())} ${pad(now.getHours())}:${pad(now.getMinutes())}`
      const history = Array.isArray(current.visitHistory) ? [...current.visitHistory] : []
      history.unshift({ id: Date.now(), timestamp, user: userName, notes: notes || '' })

      this.satkers[idx] = {
        ...current,
        lastVisitAt: timestamp,
        lastMeeting: timestamp.slice(0, 10),
        visitHistory: history,
      }
      this.persist('cbm_satkers', this.satkers)
      this.addAuditLog(userName, 'VISIT_DONE', `Kunjungan satker ${current.namaSatker} pada ${timestamp}${notes ? ' - ' + notes : ''}`)
      return { satker: this.satkers[idx], prevLastVisitAt, timestamp }
    },
    undoSatkerVisit(satkerId, prevLastVisitAt = null, userName = 'Admin CBM') {
      const idx = this.satkers.findIndex((s) => s.id === Number(satkerId))
      if (idx === -1) return null
      const current = this.satkers[idx]
      const history = Array.isArray(current.visitHistory) ? current.visitHistory.slice(1) : []
      const restoredVisit = prevLastVisitAt ?? (history[0]?.timestamp || null)

      this.satkers[idx] = {
        ...current,
        lastVisitAt: restoredVisit,
        visitHistory: history,
      }
      this.persist('cbm_satkers', this.satkers)
      this.addAuditLog(userName, 'VISIT_UNDO', `Membatalkan kunjungan terakhir satker ${current.namaSatker}`)
      return this.satkers[idx]
    },
    getSatkerServiceInfo(satker, service = 'payroll') {
      const isPayroll = service === 'payroll'
      const banks = isPayroll
        ? (satker.payrollBanks?.length ? satker.payrollBanks : [satker.payrollBank || 'Mandiri'])
        : (satker.tunkinBanks?.length ? satker.tunkinBanks : [satker.tunkinBank || 'Bank Lain'])
      const verified = isPayroll
        ? (satker.payrollVerified !== undefined ? satker.payrollVerified : Boolean(satker.givAvailable))
        : (satker.tunkinVerified !== undefined ? satker.tunkinVerified : Boolean(satker.givAvailable))

      let status = 'Perlu verifikasi'
      if (banks.includes('Mandiri')) {
        status = 'Mandiri sudah masuk'
      } else if (verified) {
        status = 'Masih di bank lain'
      }
      return { banks, verified, status }
    },
    persist(key, data) {
      localStorage.setItem(key, JSON.stringify(data))
    },
    addAuditLog(user, action, detail) {
      const now = new Date()
      const ts = now.toISOString().slice(0, 16).replace('T', ' ')
      this.auditLogs.unshift({ id: Date.now(), timestamp: ts, user, action, detail })
      this.persist('cbm_audit_logs', this.auditLogs.slice(0, 100))
    },
    addSatker(payload, userName = 'System') {
      const inst = this.institutions.find((i) => i.code === payload.institutionCode)
      const newSatker = {
        id: Date.now(),
        kodeSatker: payload.kodeSatker,
        namaSatker: payload.namaSatker,
        institutionCode: payload.institutionCode,
        institutionName: inst?.name || payload.institutionCode,
        jenisSatker: payload.jenisSatker || 'Operasional',
        jumlahPersonel: Number(payload.jumlahPersonel) || 0,
        existingPayroll: (payload.payrollBank || 'Mandiri') === 'Mandiri' ? (Number(payload.jumlahPersonel) || 0) : 0,
        payrollBank: payload.payrollBank || (payload.existingPayroll > 0 ? 'Mandiri' : 'Bank Lain'),
        tunkinBank: payload.tunkinBank || 'Bank Lain',
        givAvailable: payload.givAvailable !== false,
        picMandiriId: payload.picMandiriId || 2,
        picMandiriName: payload.picMandiriName || 'Rizky Maulana',
        prioritas: payload.prioritas || 'Medium',
        status: payload.status || 'On Progress',
        estimasiDpkMiliar: Number(payload.estimasiDpkMiliar) || 5.0,
        lastMeeting: new Date().toISOString().slice(0, 10),
        nextAction: payload.nextAction || 'Pemetaan awal & penjadwalan pertemuan',
        targetClosing: payload.targetClosing || '2026-12-30',
        picSatker: payload.picSatker || {
          nama: null, jabatan: null, bagianUnit: null, nomorKontak: null, email: null, statusHubungan: 'Belum Ada PIC',
        },
        produkPotensi: [],
        isNew: true,
      }
      this.satkers.unshift(newSatker)
      this.persist('cbm_satkers', this.satkers)
      if (newSatker.payrollBank === 'Bank Lain' || newSatker.tunkinBank === 'Bank Lain') {
        const produk = newSatker.payrollBank === 'Bank Lain' && newSatker.tunkinBank === 'Bank Lain'
          ? 'Payroll & Tunkin'
          : newSatker.payrollBank === 'Bank Lain' ? 'Payroll' : 'Tunkin'
        this.acquisitions.unshift({
          id: newSatker.id,
          targetAkuisisi: newSatker.namaSatker,
          ekosistem: newSatker.institutionName,
          produk,
          picMandiriId: newSatker.picMandiriId,
          picMandiriName: newSatker.picMandiriName,
          stage: 'Pendekatan',
          status: newSatker.status,
          prioritas: newSatker.prioritas,
          dueDate: newSatker.targetClosing,
          kendala: '-',
          nextAction: newSatker.nextAction,
        })
        this.persist('cbm_acquisitions', this.acquisitions)
      }
      this.addAuditLog(userName, 'CREATE_SATKER', `Menambahkan satker ${newSatker.namaSatker}`)
      return newSatker
    },
    updateSatker(satkerId, payload, userName = 'System') {
      const idx = this.satkers.findIndex((s) => s.id === Number(satkerId))
      if (idx === -1) return null
      const current = this.satkers[idx]
      const inst = payload.institutionCode
        ? this.institutions.find((i) => i.code === payload.institutionCode)
        : null
      const nextPayrollBank = payload.payrollBank ?? current.payrollBank ?? 'Mandiri'
      const nextPersonel = payload.jumlahPersonel !== undefined ? Number(payload.jumlahPersonel) : current.jumlahPersonel
      const updated = {
        ...current,
        ...payload,
        institutionName: inst ? inst.name : current.institutionName,
        jumlahPersonel: nextPersonel,
        existingPayroll: nextPayrollBank === 'Mandiri' ? nextPersonel : 0,
        payrollBank: nextPayrollBank,
        tunkinBank: payload.tunkinBank ?? current.tunkinBank ?? 'Bank Lain',
        picSatker: payload.picSatker ? { ...current.picSatker, ...payload.picSatker } : current.picSatker,
      }
      this.satkers[idx] = updated
      this.persist('cbm_satkers', this.satkers)
      this.addAuditLog(userName, 'UPDATE_SATKER', `Memperbarui data satker ${updated.namaSatker}`)
      return updated
    },
    importSatkers(rows, userName = 'System') {
      const added = []
      const updated = []
      let skipped = 0

      const pick = (row, keys) => {
        const entries = Object.entries(row || {})
        for (const k of keys) {
          const found = entries.find(([ek]) => ek.toLowerCase().replace(/[^a-z0-9]/g, '') === k.toLowerCase().replace(/[^a-z0-9]/g, ''))
          if (found && found[1] !== undefined && found[1] !== null && String(found[1]).trim() !== '') {
            return found[1]
          }
        }
        return null
      }

      const normCore = (val) => {
        const s = String(val || '').toUpperCase()
        if (s.includes('AL')) return 'TNI_AL'
        if (s.includes('MABES')) return 'MABES_TNI'
        return 'TNI_AU'
      }

      for (const r of rows) {
        const nama = pick(r, ['namaSatker', 'Nama_Satker', 'Nama Satker', 'Satker', 'NAMA'])
        if (!nama) {
          skipped++
          continue
        }
        const namaStr = String(nama).trim()
        const kode = pick(r, ['kodeSatker', 'Kode', 'Kode_Satker', 'Kode Satker'])
        const coreRaw = pick(r, ['institutionCode', 'Core', 'Institusi', 'Matra'])
        const personelRaw = pick(r, ['jumlahPersonel', 'Personel', 'Jumlah_Personel', 'Jumlah Personel', 'Jumlah'])
        const pBankRaw = pick(r, ['payrollBank', 'Bank_Payroll', 'Bank Payroll', 'Bank Gaji Pokok', 'Bank'])
        const tBankRaw = pick(r, ['tunkinBank', 'Bank_Tunkin', 'Bank Tunkin', 'Bank Tunjangan Kinerja'])
        const prioritasRaw = pick(r, ['prioritas', 'Prioritas'])
        const statusRaw = pick(r, ['status', 'Status'])

        const pBankStr = pBankRaw ? String(pBankRaw).trim() : null
        const tBankStr = tBankRaw ? String(tBankRaw).trim() : null
        const pBankNorm = pBankStr ? (pBankStr.toLowerCase().includes('mandiri') ? 'Mandiri' : 'Bank Lain') : undefined
        const tBankNorm = tBankStr ? (tBankStr.toLowerCase().includes('mandiri') ? 'Mandiri' : 'Bank Lain') : undefined
        const personelNum = personelRaw !== null ? Number(String(personelRaw).replace(/[^0-9]/g, '')) || 0 : undefined

        const existing = this.satkers.find((s) => s.namaSatker.toLowerCase() === namaStr.toLowerCase())
        if (existing) {
          this.updateSatker(
            existing.id,
            {
              ...(coreRaw ? { institutionCode: normCore(coreRaw) } : {}),
              ...(personelNum !== undefined ? { jumlahPersonel: personelNum } : {}),
              ...(pBankNorm ? { payrollBank: pBankNorm, payrollBanks: [pBankStr] } : {}),
              ...(tBankNorm ? { tunkinBank: tBankNorm, tunkinBanks: [tBankStr] } : {}),
              ...(prioritasRaw ? { prioritas: String(prioritasRaw) } : {}),
              ...(statusRaw ? { status: String(statusRaw) } : {}),
            },
            userName
          )
          updated.push(namaStr)
        } else {
          this.addSatker(
            {
              kodeSatker: kode ? String(kode) : `IMP-${Date.now().toString().slice(-4)}-${added.length + 1}`,
              namaSatker: namaStr,
              institutionCode: coreRaw ? normCore(coreRaw) : 'TNI_AU',
              jenisSatker: 'Import Excel',
              jumlahPersonel: personelNum ?? 500,
              payrollBank: pBankNorm || 'Bank Lain',
              tunkinBank: tBankNorm || 'Bank Lain',
              payrollBanks: pBankStr ? [pBankStr] : ['Bank Lain'],
              tunkinBanks: tBankStr ? [tBankStr] : ['Bank Lain'],
              givAvailable: true,
              prioritas: prioritasRaw ? String(prioritasRaw) : 'Medium',
              status: statusRaw ? String(statusRaw) : 'On Progress',
            },
            userName
          )
          added.push(namaStr)
        }
      }
      return { added, updated, skipped }
    },
    updateSatker(id, updates, userName = 'System') {
      const idx = this.satkers.findIndex((s) => s.id === Number(id))
      if (idx !== -1) {
        this.satkers[idx] = { ...this.satkers[idx], ...updates }
        this.persist('cbm_satkers', this.satkers)
        this.addAuditLog(userName, 'UPDATE_SATKER', `Memperbarui satker ${this.satkers[idx].namaSatker}`)
      }
    },
    deleteSatker(id, userName = 'System') {
      const idx = this.satkers.findIndex((s) => s.id === Number(id))
      if (idx === -1) return null
      const [removed] = this.satkers.splice(idx, 1)
      this.persist('cbm_satkers', this.satkers)
      this.addAuditLog(userName, 'DELETE_SATKER', `Menghapus satker ${removed.namaSatker}`)
      return removed
    },
    addVendor(payload, userName = 'System') {
      const inst = this.institutions.find((i) => i.code === payload.institutionCode)
      const newVendor = {
        id: Date.now(),
        ...payload,
        institutionName: inst?.name || payload.institutionCode,
        riwayatAktivitas: [],
        isNew: true,
      }
      this.vendors.unshift(newVendor)
      this.persist('cbm_vendors', this.vendors)
      this.addAuditLog(userName, 'CREATE_VENDOR', `Menambahkan vendor ${newVendor.namaVendor}`)
    },
    deleteVendor(id, userName = 'System') {
      const idx = this.vendors.findIndex((v) => v.id === Number(id))
      if (idx === -1) return null
      const [removed] = this.vendors.splice(idx, 1)
      this.persist('cbm_vendors', this.vendors)
      this.addAuditLog(userName, 'DELETE_VENDOR', `Menghapus vendor ${removed.namaVendor}`)
      return removed
    },
    mapVendorFromApi(v) {
      const instCode = (v.institution && v.institution.code) || v.institution_code || 'MABES_TNI'
      const matraCodes = instCode === 'TNI_AL' ? ['TNI_AL'] : instCode === 'TNI_AU' ? ['TNI_AU'] : ['MABES_TNI']
      return {
        id: v.id,
        namaVendor: v.nama_vendor,
        institutionCode: instCode,
        institutionName: (v.institution && v.institution.name) || v.institution_name || instCode,
        satkerName: (v.satker && v.satker.nama_satker) || v.satker_name || '-',
        levelVendor: v.level_vendor,
        jenisBelanja: v.jenis_belanja,
        existingBank: v.existing_bank,
        potensiBisnis: v.potensi_bisnis,
        estimasiDpkMiliar: Number(v.estimasi_dpk_miliar) || 0,
        potensiPayroll: Number(v.potensi_payroll) || 0,
        produkExisting: v.produk_existing,
        picVendorNama: v.pic_vendor_nama,
        picVendorKontak: v.pic_vendor_kontak,
        picMandiriName: (v.picMandiri && v.picMandiri.name) || v.pic_mandiri_name || '-',
        status: v.status_akuisisi,
        kendala: v.kendala,
        nextAction: v.next_action,
        matraCodes,
        isNew: false,
        riwayatAktivitas: [],
      }
    },
    async fetchVendors() {
      this.isLoadingVendors = true
      try {
        const res = await fetch('/api/vendors', {
          headers: { Accept: 'application/json' },
        })
        if (!res.ok) throw new Error(`Server responded ${res.status}`)
        const data = await res.json()
        this.vendors = Array.isArray(data) ? data.map((v) => this.mapVendorFromApi(v)) : []
        this.persist('cbm_vendors', this.vendors)
      } catch (err) {
        console.warn('Vendor API fetch gagal, menggunakan data simulasi lokal:', err.message)
      } finally {
        this.isLoadingVendors = false
      }
    },
    addBusinessArea(payload, userName = 'System') {
      const newArea = { id: Date.now(), ...payload, isNew: true }
      this.businessAreas.unshift(newArea)
      this.persist('cbm_business_areas', this.businessAreas)
      this.addAuditLog(userName, 'CREATE_AREA_BISNIS', `Menambahkan area bisnis ${newArea.namaUsaha}`)
    },
    updateBusinessArea(id, updates, userName = 'System') {
      const idx = this.businessAreas.findIndex((a) => a.id === Number(id))
      if (idx === -1) return null
      this.businessAreas[idx] = { ...this.businessAreas[idx], ...updates }
      this.persist('cbm_business_areas', this.businessAreas)
      this.addAuditLog(userName, 'UPDATE_AREA_BISNIS', `Memperbarui area bisnis ${this.businessAreas[idx].namaUsaha}`)
      return this.businessAreas[idx]
    },
    deleteBusinessArea(id, userName = 'System') {
      const idx = this.businessAreas.findIndex((a) => a.id === Number(id))
      if (idx === -1) return null
      const [removed] = this.businessAreas.splice(idx, 1)
      this.persist('cbm_business_areas', this.businessAreas)
      this.addAuditLog(userName, 'DELETE_AREA_BISNIS', `Menghapus area bisnis ${removed.namaUsaha}`)
      return removed
    },
    updateAcquisition(id, updates, userName = 'System') {
      const idx = this.acquisitions.findIndex((a) => a.id === Number(id))
      if (idx !== -1) {
        this.acquisitions[idx] = { ...this.acquisitions[idx], ...updates }
        this.persist('cbm_acquisitions', this.acquisitions)
        this.addAuditLog(userName, 'UPDATE_ACQUISITION', `Update akuisisi: ${this.acquisitions[idx].targetAkuisisi} -> ${updates.stage || updates.status || 'Updated'}`)
        if (this.acquisitions[idx].stage === 'Realisasi' || this.acquisitions[idx].status === 'Converted') {
          this.markSatkerDeal(this.acquisitions[idx].targetAkuisisi, 'both', userName)
        }
      }
    },
    addAcquisition(payload, userName = 'System') {
      const item = { id: Date.now(), ...payload }
      this.acquisitions.unshift(item)
      this.persist('cbm_acquisitions', this.acquisitions)
      this.addAuditLog(userName, 'CREATE_ACQUISITION', `Menambahkan pipeline ${item.targetAkuisisi}`)
    },
    markSatkerDeal(targetNama, dealScope = 'both', userName = 'System') {
      if (!targetNama) return null
      const q = targetNama.trim().toLowerCase()
      const idx = this.satkers.findIndex((s) => s.namaSatker.toLowerCase() === q)
      if (idx === -1) return null
      const current = this.satkers[idx]
      const nextPayrollBank = (dealScope === 'payroll' || dealScope === 'both') ? 'Mandiri' : (current.payrollBank || 'Bank Lain')
      const nextTunkinBank = (dealScope === 'tunkin' || dealScope === 'both') ? 'Mandiri' : (current.tunkinBank || 'Bank Lain')
      const updated = {
        ...current,
        payrollBank: nextPayrollBank,
        tunkinBank: nextTunkinBank,
        givAvailable: nextPayrollBank === 'Mandiri' ? true : current.givAvailable,
        existingPayroll: nextPayrollBank === 'Mandiri' ? current.jumlahPersonel : current.existingPayroll,
        status: nextPayrollBank === 'Mandiri' && nextTunkinBank === 'Mandiri' ? 'Closed' : 'On Track',
      }
      this.satkers[idx] = updated
      this.persist('cbm_satkers', this.satkers)
      // Auto-sync ke pipeline akuisisi jika ada target yang cocok
      const acqIdx = this.acquisitions.findIndex((a) => a.targetAkuisisi.toLowerCase() === q)
      if (acqIdx !== -1) {
        this.acquisitions[acqIdx] = {
          ...this.acquisitions[acqIdx],
          stage: 'Realisasi',
          status: 'Converted',
        }
        this.persist('cbm_acquisitions', this.acquisitions)
      }
      const label = dealScope === 'payroll' ? 'Payroll' : dealScope === 'tunkin' ? 'Tunkin' : 'Payroll & Tunkin'
      this.addAuditLog(userName, 'SATKER_DEAL', `Deal ${label} satker ${updated.namaSatker}`)
      return updated
    },
    addActivity(payload, userName = 'System') {
      const item = { id: Date.now(), ...payload }
      this.activities.unshift(item)
      this.persist('cbm_activities', this.activities)
      this.addAuditLog(userName, 'CREATE_ACTIVITY', `Mencatat aktivitas ${item.jenisAktivitas}: ${item.targetNama}`)
      if (item.isDeal || item.status === 'Deal') {
        this.markSatkerDeal(item.targetNama, item.dealScope || 'both', userName)
      }
    },
    updateActivityStatus(id, status, hasilPertemuan, nextAction, userName = 'System', dealScope = 'both') {
      const idx = this.activities.findIndex((a) => a.id === Number(id))
      if (idx !== -1) {
        this.activities[idx] = {
          ...this.activities[idx],
          status,
          ...(hasilPertemuan ? { hasilPertemuan } : {}),
          ...(nextAction ? { nextAction } : {}),
        }
        this.persist('cbm_activities', this.activities)
        this.addAuditLog(userName, 'UPDATE_ACTIVITY', `Update status aktivitas ${this.activities[idx].targetNama} -> ${status}`)
        if (status === 'Deal') {
          this.markSatkerDeal(this.activities[idx].targetNama, dealScope, userName)
        }
      }
    },
    updateProductConfig(productId, target, actual, weightPercent, userName = 'Admin CBM') {
      const idx = this.products.findIndex((p) => p.id === productId)
      if (idx !== -1) {
        const oldActual = this.products[idx].actual
        this.products[idx] = {
          ...this.products[idx],
          actualPrev: oldActual, // shift: realisasi lama jadi H-1
          target: Number(target),
          actual: Number(actual),
          weightPercent: Number(weightPercent),
        }
        this.persist('cbm_products', this.products)
        this.addAuditLog(userName, 'UPDATE_PRODUCT_CONFIG', `Update produk ${this.products[idx].name} (Target: ${target}, Realisasi: ${actual}, Bobot: ${weightPercent}%)`)
      }
    },
    resetSimulationData() {
      localStorage.removeItem('cbm_products')
      localStorage.removeItem('cbm_satkers')
      localStorage.removeItem('cbm_vendors')
      localStorage.removeItem('cbm_business_areas')
      localStorage.removeItem('cbm_acquisitions')
      localStorage.removeItem('cbm_activities')
      this.products = JSON.parse(JSON.stringify(INITIAL_PRODUCTS))
      this.satkers = JSON.parse(JSON.stringify(INITIAL_SATKERS))
      this.vendors = JSON.parse(JSON.stringify(INITIAL_VENDORS))
      this.businessAreas = JSON.parse(JSON.stringify(INITIAL_BUSINESS_AREAS))
      this.acquisitions = JSON.parse(JSON.stringify(INITIAL_ACQUISITIONS))
      this.activities = JSON.parse(JSON.stringify(INITIAL_ACTIVITIES))
    },
  },
})
