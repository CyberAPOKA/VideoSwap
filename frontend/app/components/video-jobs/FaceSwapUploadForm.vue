<script setup lang="ts">
import VideoPreview from "~/components/video-jobs/VideoPreview.vue";
import { videoJobsService } from "~/services/videoJobsService";

const emit = defineEmits<{
  (e: "created", uuid: string): void;
}>();

const videoFile = ref<File | null>(null);
const faceFile = ref<File | null>(null);
const isLoading = ref(false);
const error = ref<string | null>(null);

const videoInputRef = ref<HTMLInputElement | null>(null);
const faceInputRef = ref<HTMLInputElement | null>(null);

const pickVideo = () => videoInputRef.value?.click();
const pickFace = () => faceInputRef.value?.click();

const onSubmit = async () => {
  error.value = null;
  if (!videoFile.value || !faceFile.value) {
    error.value = "Selecione um vídeo e uma imagem de rosto.";
    return;
  }

  const form = new FormData();
  form.append("video", videoFile.value);
  form.append("face", faceFile.value);

  isLoading.value = true;
  try {
    const svc = videoJobsService();
    const job = await svc.createFaceSwapJob(form);
    emit("created", job.uuid);
  } catch (e) {
    error.value = e instanceof Error ? e.message : "Falha ao criar job";
  } finally {
    isLoading.value = false;
  }
};
</script>

<template>
  <form class="space-y-4" @submit.prevent="onSubmit">
    <div class="grid gap-4 md:grid-cols-2">
      <div>
        <label class="mb-2 block text-sm text-white/70">Vídeo</label>
        <input
          ref="videoInputRef"
          class="sr-only"
          type="file"
          accept="video/mp4,video/webm,video/quicktime"
          @change="(e) => (videoFile = (e.target as HTMLInputElement).files?.[0] ?? null)"
        />
        <button
          type="button"
          class="w-full rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-left text-sm hover:bg-white/10"
          @click="pickVideo"
        >
          <span class="text-white/70">
            {{ videoFile ? videoFile.name : "Selecionar vídeo…" }}
          </span>
        </button>
        <div class="mt-3">
          <VideoPreview :file="videoFile" kind="video" />
        </div>
      </div>

      <div>
        <label class="mb-2 block text-sm text-white/70">Rosto</label>
        <input
          ref="faceInputRef"
          class="sr-only"
          type="file"
          accept="image/jpeg,image/png,image/webp"
          @change="(e) => (faceFile = (e.target as HTMLInputElement).files?.[0] ?? null)"
        />
        <button
          type="button"
          class="w-full rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-left text-sm hover:bg-white/10"
          @click="pickFace"
        >
          <span class="text-white/70">
            {{ faceFile ? faceFile.name : "Selecionar imagem…" }}
          </span>
        </button>
        <div class="mt-3">
          <VideoPreview :file="faceFile" kind="image" />
        </div>
      </div>
    </div>

    <div v-if="error" class="rounded-lg border border-red-400/20 bg-red-500/10 p-3 text-sm text-red-200">
      {{ error }}
    </div>

    <button
      class="inline-flex items-center justify-center rounded-lg bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400 disabled:cursor-not-allowed disabled:opacity-60"
      type="submit"
      :disabled="isLoading"
    >
      {{ isLoading ? "Processando..." : "Processar" }}
    </button>
  </form>
</template>

