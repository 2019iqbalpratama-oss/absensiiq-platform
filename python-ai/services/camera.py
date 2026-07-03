import cv2
import os
from datetime import datetime

from services.detector import detect_faces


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

    # Deteksi wajah
    faces = detect_faces(frame)

    # Gambar kotak hijau
    for (x, y, w, h) in faces:

        cv2.rectangle(
            frame,
            (x, y),
            (x + w, y + h),
            (0, 255, 0),
            2
        )

    os.makedirs("uploads", exist_ok=True)

    filename = datetime.now().strftime("%Y%m%d_%H%M%S") + ".jpg"

    filepath = os.path.join("uploads", filename)

    cv2.imwrite(filepath, frame)

    camera.release()

    return {
        "success": True,
        "message": "Capture berhasil",
        "faces_detected": len(faces),
        "filename": filename,
        "path": filepath
    }