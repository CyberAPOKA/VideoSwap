#!/bin/sh

if [ ! -d "/app/facefusion" ]; then
  git clone https://github.com/facefusion/facefusion.git /app/facefusion
fi

cd /app/facefusion
python -m pip install -r requirements.txt

# Fallback para ambientes headless onde o opencv do FaceFusion falhar/for removido.
python -m pip install opencv-python-headless

