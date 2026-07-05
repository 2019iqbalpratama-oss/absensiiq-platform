import os
import time
from datetime import datetime

import cv2

from services.detector import detect_faces


UPLOAD_DIR = "uploads"
EMPLOYEE_DIR = os.path.join(UPLOAD_DIR, "employees")


# ==========================================================
# Helper
# ==========================================================

def create_employee_folder(employee_code):

    folder = os.path.join(
        EMPLOYEE_DIR,
        employee_code
    )

    os.makedirs(
        folder,
        exist_ok=True
    )

    return folder


def crop_face(frame, face):

    x, y, w, h = face

    face = frame[
        y:y + h,
        x:x + w
    ]

    face = cv2.resize(
        face,
        (224, 224)
    )

    return face


def save_face(folder, image, index):

    filename = f"face_{index}.jpg"

    filepath = os.path.join(
        folder,
        filename
    )

    cv2.imwrite(
        filepath,
        image
    )

    return filepath


# ==========================================================
# Camera Test
# ==========================================================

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

    faces = detect_faces(frame)

    for (x, y, w, h) in faces:

        cv2.rectangle(
            frame,
            (x, y),
            (x + w, y + h),
            (0, 255, 0),
            2
        )

    os.makedirs(
        UPLOAD_DIR,
        exist_ok=True
    )

    filename = datetime.now().strftime(
        "%Y%m%d_%H%M%S"
    ) + ".jpg"

    filepath = os.path.join(
        UPLOAD_DIR,
        filename
    )

    cv2.imwrite(
        filepath,
        frame
    )

    camera.release()

    return {
        "success": True,
        "faces_detected": len(faces),
        "filename": filename,
        "path": filepath
    }


# ==========================================================
# Face Registration
# ==========================================================

def register_face(employee_code):

    camera = cv2.VideoCapture(0)

    if not camera.isOpened():

        return {
            "success": False,
            "message": "Camera tidak ditemukan."
        }

    employee_folder = create_employee_folder(
        employee_code
    )

    instructions = [
        "Look Straight",
        "Turn Left",
        "Turn Right",
        "Look Up",
        "Look Straight"
    ]

    total_images = 5
    saved = 0

    while saved < total_images:

        ret, frame = camera.read()

        if not ret:
            continue

        display = frame.copy()

        faces = detect_faces(frame)

        for (x, y, w, h) in faces:

            cv2.rectangle(
                display,
                (x, y),
                (x + w, y + h),
                (0, 255, 0),
                2
            )

        cv2.putText(
            display,
            "ABSENSIIQ Face Registration",
            (20, 30),
            cv2.FONT_HERSHEY_SIMPLEX,
            0.8,
            (255, 255, 255),
            2
        )

        cv2.putText(
            display,
            f"Progress : {saved}/{total_images}",
            (20, 65),
            cv2.FONT_HERSHEY_SIMPLEX,
            0.7,
            (0, 255, 0),
            2
        )

        cv2.putText(
            display,
            f"Instruction : {instructions[saved]}",
            (20, 95),
            cv2.FONT_HERSHEY_SIMPLEX,
            0.7,
            (255, 255, 0),
            2
        )

        cv2.putText(
            display,
            "ESC = Cancel",
            (20, 125),
            cv2.FONT_HERSHEY_SIMPLEX,
            0.6,
            (180, 180, 180),
            2
        )

        cv2.imshow(
            "ABSENSIIQ Face Registration",
            display
        )

        key = cv2.waitKey(1)

        if key == 27:

            camera.release()
            cv2.destroyAllWindows()

            return {
                "success": False,
                "message": "Registrasi dibatalkan."
            }

        if len(faces) != 1:
            continue

        x, y, w, h = faces[0]

        if w < 120 or h < 120:

            cv2.putText(
                display,
                "Move Closer",
                (20, 170),
                cv2.FONT_HERSHEY_SIMPLEX,
                0.8,
                (0, 0, 255),
                2
            )

            cv2.imshow(
                "ABSENSIIQ Face Registration",
                display
            )

            cv2.waitKey(1)

            continue

        for countdown in [3, 2, 1]:

            temp = display.copy()

            cv2.putText(
                temp,
                str(countdown),
                (270, 250),
                cv2.FONT_HERSHEY_DUPLEX,
                3,
                (0, 0, 255),
                5
            )

            cv2.imshow(
                "ABSENSIIQ Face Registration",
                temp
            )

            cv2.waitKey(1000)

        face = crop_face(
            frame,
            faces[0]
        )

        save_face(
            employee_folder,
            face,
            saved + 1
        )

        saved += 1

        flash = display.copy()

        cv2.putText(
            flash,
            "CAPTURED!",
            (180, 220),
            cv2.FONT_HERSHEY_DUPLEX,
            1.3,
            (0, 255, 0),
            3
        )

        cv2.imshow(
            "ABSENSIIQ Face Registration",
            flash
        )

        cv2.waitKey(500)

        time.sleep(0.3)

    camera.release()

    cv2.destroyAllWindows()

    return {
        "success": True,
        "employee_code": employee_code,
        "images_saved": saved,
        "folder": employee_folder,
        "message": "Face registration completed."
    }