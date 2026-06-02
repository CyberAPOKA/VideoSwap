## VideoSwap

Monorepo:
- `backend` (Laravel API)
- `frontend` (Nuxt)
- `ai-worker` (FastAPI + FaceFusion)

### Subir com Docker

```bash
docker compose down
docker compose up -d --build
```

### Instalar FaceFusion no container do worker

```bash
docker exec -it videoswap_ai_worker sh
sh install-facefusion.sh
ls -la /app/facefusion/facefusion.py
```

### Healthcheck

```bash
curl http://localhost:9002/health
```

### Teste end-to-end

Abra `http://localhost:9000/face-swap`, envie um `.mp4` curto e uma imagem `.jpg/.png`.