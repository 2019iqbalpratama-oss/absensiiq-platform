import cv2
import os
from datetime import datetime


def capture_photo():
    camera = cv2.VideoCapture(0)

    if not camera.isOpened():
        return {
            "success": False,
            "message": "Camera tidak ditemukan."
        }

    ret, frame = camera.read()

    if not ret:
        camera.release()
        return {
            "success": False,
            "message": "Gagal mengambil gambar."
        }

    os.makedirs("uploads", exist_ok=True)

    filename = datetime.now().strftime("%Y%m%d_%H%M%S") + ".jpg"
    filepath = os.path.join("uploads", filename)

    cv2.imwrite(filepath, frame)

    camera.release()

    return {
        "success": True,
        "filename": filename,
        "path": filepath
    }