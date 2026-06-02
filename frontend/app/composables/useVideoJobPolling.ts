import type { VideoJob } from "~/types/video-job";
import { videoJobsService } from "~/services/videoJobsService";

export function useVideoJobPolling(uuid: Ref<string | null>) {
  const svc = videoJobsService();

  const job = ref<VideoJob | null>(null);
  const isPolling = ref(false);
  const error = ref<string | null>(null);

  let timer: ReturnType<typeof setInterval> | null = null;

  const stop = () => {
    if (timer) clearInterval(timer);
    timer = null;
    isPolling.value = false;
  };

  const tick = async () => {
    if (!uuid.value) return;
    try {
      job.value = await svc.getVideoJob(uuid.value);
      error.value = null;
      if (job.value.status === "completed" || job.value.status === "failed") stop();
    } catch (e) {
      error.value = e instanceof Error ? e.message : "Erro ao buscar job";
    }
  };

  const start = async () => {
    if (!uuid.value) return;
    stop();
    isPolling.value = true;
    await tick();
    timer = setInterval(tick, 2000);
  };

  onBeforeUnmount(() => stop());

  watch(uuid, () => {
    if (uuid.value) start();
    else stop();
  });

  return { job, isPolling, error, start, stop };
}

