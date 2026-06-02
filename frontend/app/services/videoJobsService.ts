import type { VideoJob } from "~/types/video-job";
import { useApi } from "~/services/api";

type ApiEnvelope<T> = { data: T };
type ApiPaginated<T> = { data: T[] };

export function videoJobsService() {
  const api = useApi();

  return {
    async createFaceSwapJob(payload: FormData): Promise<VideoJob> {
      const res = await api<ApiEnvelope<VideoJob>>("/v1/face-swap", {
        method: "POST",
        body: payload,
      });
      return res.data;
    },

    async getVideoJob(uuid: string): Promise<VideoJob> {
      const res = await api<ApiEnvelope<VideoJob>>(`/v1/video-jobs/${uuid}`, {
        method: "GET",
      });
      return res.data;
    },

    async listVideoJobs(): Promise<VideoJob[]> {
      const res = await api<ApiPaginated<VideoJob>>("/v1/video-jobs", {
        method: "GET",
      });
      return res.data;
    },
  };
}

