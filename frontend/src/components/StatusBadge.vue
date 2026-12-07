<template>
  <span
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold border whitespace-nowrap"
    :class="badgeStyle"
  >
    <span class="h-1.5 w-1.5 rounded-full" :class="dotStyle"></span>
    {{ label }}
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: { type: String, required: true },
})

const label = computed(() => props.status)

const variant = computed(() => {
  const s = (props.status || '').toLowerCase()
  if (['on track', 'achieved', 'selesai', 'converted', 'existing mandiri', 'existing nasabah', 'sangat baik', 'aktif', 'low'].includes(s)) {
    return 'green'
  }
  if (['on progress', 'dalam proses', 'terjadwal', 'kontak awal'].includes(s)) {
    return 'blue'
  }
  if (['follow up', 'perlu pembaruan', 'potensi baru', 'prospek baru', 'medium'].includes(s)) {
    return 'yellow'
  }
  if (['blocked', 'overdue', 'urgent', 'high'].includes(s)) {
    return 'red'
  }
  return 'gray'
})

const badgeStyle = computed(() => ({
  green: 'bg-emerald-50 text-emerald-700 border-emerald-200',
  blue: 'bg-blue-50 text-[#0055D4] border-blue-200',
  yellow: 'bg-amber-50 text-amber-700 border-amber-200',
  red: 'bg-rose-50 text-rose-700 border-rose-200',
  gray: 'bg-slate-100 text-slate-600 border-slate-200',
}[variant.value]))

const dotStyle = computed(() => ({
  green: 'bg-emerald-500',
  blue: 'bg-[#0055D4]',
  yellow: 'bg-amber-500',
  red: 'bg-rose-500',
  gray: 'bg-slate-400',
}[variant.value]))
</script>
