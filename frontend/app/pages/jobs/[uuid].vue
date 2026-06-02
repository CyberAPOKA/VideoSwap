<script setup lang="ts">
import type { VideoJob } from "~/types/video-job";
import { videoJobsService } from "~/services/videoJobsService";
import ResultVideoPlayer from "~/components/video-jobs/ResultVideoPlayer.vue";
import VideoJobStatusCard from "~/components/video-jobs/VideoJobStatusCard.vue";

const route = useRoute();
const uuid = computed(() => String(route.params.uuid || ""));

const svc = videoJobsService();
const job = ref<VideoJob | null>(null);
const error = ref<string | null>(null);

const load = async () => {
  try {
    job.value = await svc.getVideoJob(uuid.value);
    error.value = null;
  } catch (e) {
    error.value = e instanceof Error ? e.message : "Erro ao buscar job";
  }
};

await load();
</script>

<template>
  <div class="min-h-screen bg-zinc-950 text-white">
    <div class="mx-auto max-w-4xl p-6">
      <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Job</h1>
        <NuxtLink to="/face-swap" class="text-sm text-white/70 hover:text-white">Voltar</NuxtLink>
      </div>

      <div v-if="error" class="rounded-lg border border-red-400/20 bg-red-500/10 p-3 text-sm text-red-200">
        {{ error }}
      </div>

      <div v-else-if="job" class="space-y-6">
        <VideoJobStatusCard :job="job" />

        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
          <div class="text-sm text-white/70">UUID</div>
          <div class="mt-1 font-mono text-sm">{{ job.uuid }}</div>
        </div>

        <ResultVideoPlayer v-if="job.status === 'completed' && job.output_video_url" :url="job.output_video_url" />
      </div>

      <div v-else class="text-sm text-white/60">Carregando…</div>
    </div>
  </div>
</template>

