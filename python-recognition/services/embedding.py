import os
from pathlib import Path

import cv2
import numpy as np
from insightface.app import FaceAnalysis

from services.repository import save_embedding


# ==========================================================
# InsightFace
# ==========================================================

face_app = FaceAnalysis(name="buffalo_l")

face_app.prepare(
    ctx_id=0,
    det_size=(640, 640)
)


# ==========================================================
# Path Project
# ==========================================================

BASE_DIR = Path(__file__).resolve().parent.parent.parent

REGISTER_UPLOAD = (
    BASE_DIR
    / "python-register"
    / "uploads"
    / "employees"
)


# ==========================================================
# Generate Embedding dari 1 Gambar
# ==========================================================

def generate_embedding(image_path):

    image = cv2.imread(str(image_path))

    if image is None:
        return None

    faces = face_app.get(image)

    if len(faces) == 0:
        return None

    return faces[0].embedding


# ==========================================================
# Generate Embedding Employee
# ==========================================================

def generate_employee_embedding(employee_code):

    folder = REGISTER_UPLOAD / employee_code

    if not folder.exists():

        return {
            "success": False,
            "message": f"Folder employee tidak ditemukan: {folder}"
        }

    embeddings = []

    for file in folder.glob("*.jpg"):

        emb = generate_embedding(file)

        if emb is not None:
            embeddings.append(emb)

    if len(embeddings) == 0:

        return {
            "success": False,
            "message": "Tidak ada wajah yang valid."
        }

    average_embedding = np.mean(
        embeddings,
        axis=0
    )

    save_path = save_embedding(
        employee_code,
        average_embedding
    )

    return {
        "success": True,
        "employee_code": employee_code,
        "images_used": len(embeddings),
        "embedding_file": save_path
    }