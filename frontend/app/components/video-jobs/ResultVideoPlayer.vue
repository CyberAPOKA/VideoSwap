<script setup lang="ts">
defineProps<{ url: string }>();
</script>

<template>
  <div class="rounded-xl border border-white/10 bg-white/5 p-4">
    <div class="mb-2 text-sm text-white/70">Vídeo final</div>
    <video class="w-full rounded-md" :src="url" controls />
  </div>
</template>

