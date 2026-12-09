<template>
  <div class="flex h-dvh w-full max-w-full overflow-hidden bg-[#F5F7FB]">
    <MandiriSidebar />
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
      <GlobalHeader />
      <main class="flex-1 min-w-0 overflow-y-auto overflow-x-hidden p-4 sm:p-5">
        <div class="w-full max-w-[1600px] mx-auto min-w-0">
          <router-view />
        </div>
      </main>
    </div>

    <!-- Toast Notifications -->
    <div class="fixed bottom-4 right-4 z-[9999] space-y-2">
      <div
        v-for="t in ui.toasts"
        :key="t.id"
        class="px-4 py-2.5 rounded-[10px] shadow-lg border text-[12px] font-medium flex items-center gap-2 bg-white"
        :class="t.type === 'error' ? 'border-rose-200 text-rose-700' : 'border-emerald-200 text-emerald-700'"
      >
        <span class="w-2 h-2 rounded-full" :class="t.type === 'error' ? 'bg-rose-500' : 'bg-emerald-500'"></span>
        {{ t.message }}
      </div>
    </div>
  </div>
</template>

<script setup>
import MandiriSidebar from '@/components/MandiriSidebar.vue'
import GlobalHeader from '@/components/GlobalHeader.vue'
import { useUiStore } from '@/stores/ui'

const ui = useUiStore()
</script>
