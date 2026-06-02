<script setup lang="ts">
import type { VideoJob } from "~/types/video-job";

defineProps<{ job: VideoJob }>();

const statusLabel = (s: VideoJob["status"]) => {
  if (s === "pending") return "Pendente";
  if (s === "processing") return "Processando";
  if (s === "completed") return "Concluído";
  return "Falhou";
};
</script>

<template>
  <div class="rounded-xl border border-white/10 bg-white/5 p-4">
    <div class="flex items-center justify-between gap-4">
      <div class="text-sm text-white/70">Status</div>
      <div class="text-sm font-semibold">{{ statusLabel(job.status) }}</div>
    </div>

    <div class="mt-3">
      <div class="flex items-center justify-between text-xs text-white/60">
        <span>Progresso</span>
        <span>{{ job.progress }}%</span>
      </div>
      <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-white/10">
        <div
          class="h-full rounded-full bg-indigo-500 transition-all"
          :style="{ width: `${job.progress}%` }"
        />
      </div>
    </div>

    <div v-if="job.status === 'failed' && job.error_message" class="mt-3 text-sm text-red-300">
      {{ job.error_message }}
    </div>
  </div>
</template>

