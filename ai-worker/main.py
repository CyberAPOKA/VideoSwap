from fastapi import FastAPI

app = FastAPI()

@app.get("/")
def health():
    return {
        "service": "VideoSwap AI Worker",
        "status": "running"
    }