<script setup lang="ts">
import FaceSwapUploadForm from "~/components/video-jobs/FaceSwapUploadForm.vue";
import ResultVideoPlayer from "~/components/video-jobs/ResultVideoPlayer.vue";
import VideoJobStatusCard from "~/components/video-jobs/VideoJobStatusCard.vue";

const uuid = ref<string | null>(null);

const { job, isPolling, error, start } = useVideoJobPolling(uuid);

const onCreated = (id: string) => {
  uuid.value = id;
  start();
};

const resultUrl = computed(() => job.value?.output_video_url || null);
</script>

<template>
  <div class="min-h-screen bg-zinc-950 text-white">
    <div class="mx-auto max-w-5xl p-6">
      <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Face Swap</h1>
        <NuxtLink to="/" class="text-sm text-white/70 hover:text-white">Início</NuxtLink>
      </div>

      <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
          <h2 class="text-lg font-semibold">Upload</h2>
          <p class="mt-1 text-sm text-white/60">Envie um vídeo curto e uma imagem de rosto.</p>
          <div class="mt-4">
            <FaceSwapUploadForm @created="onCreated" />
          </div>
        </div>

        <div class="space-y-6">
          <div v-if="job" class="space-y-4">
            <VideoJobStatusCard :job="job" />

            <div class="rounded-xl border border-white/10 bg-white/5 p-4">
              <div class="text-sm text-white/70">Job</div>
              <NuxtLink
                class="mt-2 block text-sm font-semibold text-indigo-300 hover:text-indigo-200"
                :to="`/jobs/${job.uuid}`"
              >
                Ver detalhes: {{ job.uuid }}
              </NuxtLink>
            </div>

            <ResultVideoPlayer v-if="job.status === 'completed' && resultUrl" :url="resultUrl" />
          </div>

          <div v-else class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-white/60">
            Nenhum job criado ainda.
          </div>

          <div v-if="isPolling" class="text-xs text-white/50">Atualizando a cada 2s…</div>
          <div v-if="error" class="text-sm text-red-300">{{ error }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

