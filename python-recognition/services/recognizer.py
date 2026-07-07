"""
==========================================================
ABSENSIIQ Recognition Engine
Version : 3.0 (PART 1)
==========================================================
"""

import time
import cv2
import numpy as np

from services.detector import FaceDetector
from services.matcher import FaceMatcher
from services.renderer import Renderer
from services.repository import load_all_embeddings
from services.logger import recognition_log, error_log
from services.api_client import AttendanceAPI

from config import (
    CAMERA_INDEX,
    WINDOW_NAME,
    EXIT_KEY,
    RELOAD_KEY
)


class Recognizer:
    """
    ABSENSIIQ Recognition Engine
    """

    def __init__(self):

        # Detector
        self.detector = FaceDetector()

        # Database
        self.database = load_all_embeddings()

        # Matcher
        self.matcher = FaceMatcher(
            self.database
        )

        # Laravel API
        self.api = AttendanceAPI()

        # Cache
        self.last_employee = None
        self.last_sent = 0

        # Future Sprint 4
        self.tracker = None

        # Future Sprint 5
        self.spoof_detector = None

        print(
            f"Recognition Engine Ready ({len(self.database)} Employees)"
        )

    # ======================================================
    # DATABASE
    # ======================================================

    def reload_database(self):

        self.database = load_all_embeddings()

        self.matcher.update_database(
            self.database
        )

        print(
            f"Database Reloaded ({len(self.database)} Employees)"
        )

    # ======================================================
    # MATCH
    # ======================================================

    def recognize_embedding(
        self,
        embedding
    ):

        return self.matcher.match(
            embedding
        )

    # ======================================================
    # DETECT FRAME
    # ======================================================

    def recognize_frame(
        self,
        frame: np.ndarray
    ) -> list:

        faces = self.detector.detect(
            frame
        )

        results = []

        for face in faces:

            result = self.recognize_embedding(
                face.embedding
            )

            result["bbox"] = (
                face.bbox.astype(int)
            )

            result["embedding"] = (
                face.embedding
            )

            results.append(result)

        return results

    # ======================================================
    # IMAGE
    # ======================================================

    def recognize_image(
        self,
        image_path: str
    ):

        image = cv2.imread(
            image_path
        )

        if image is None:

            raise FileNotFoundError(
                image_path
            )

        return self.recognize_frame(
            image
        )

    # ======================================================
    # FPS
    # ======================================================

    @staticmethod
    def calculate_fps(
        previous
    ):

        current = time.time()

        fps = 1 / (
            current - previous
        )

        return fps, current

    # ======================================================
    # API
    # ======================================================

    def send_attendance(
        self,
        result
    ):

        current = time.time()

        employee_code = result[
            "employee_code"
        ]

        if (

            employee_code == self.last_employee

            and

            current - self.last_sent < 10

        ):

            return

        try:

            response = self.api.send(

                employee_code=employee_code,

                confidence=result[
                    "confidence"
                ]

            )

            print(response)

            self.last_employee = (
                employee_code
            )

            self.last_sent = (
                current
            )

        except Exception as e:

            error_log(str(e))

            print(e)
                # ======================================================
    # LIVE RECOGNITION
    # ======================================================

    def live(self):

        cap = cv2.VideoCapture(
            CAMERA_INDEX
        )

        if not cap.isOpened():

            print("Camera tidak ditemukan.")

            return

        previous = time.time()

        print("=" * 60)
        print("ABSENSIIQ Recognition Engine")
        print("=" * 60)
        print("ESC : Exit")
        print("R   : Reload Database")
        print("=" * 60)

        while True:

            success, frame = cap.read()

            if not success:

                print("Frame gagal dibaca.")

                break

            try:

                results = self.recognize_frame(
                    frame
                )

            except Exception as e:

                error_log(str(e))

                print(e)

                continue

            fps, previous = self.calculate_fps(
                previous
            )

            for result in results:

                Renderer.draw(
                    frame,
                    result
                )

                if result["recognized"]:

                    recognition_log(

                        result["employee_code"],

                        result["confidence"],

                        "SUCCESS"

                    )

                    self.send_attendance(
                        result
                    )

                else:

                    recognition_log(

                        "UNKNOWN",

                        result["confidence"],

                        "FAILED"

                    )

            Renderer.draw_fps(
                frame,
                fps
            )

            cv2.imshow(
                WINDOW_NAME,
                frame
            )

            key = cv2.waitKey(1) & 0xFF

            if key == EXIT_KEY:

                print(
                    "Recognition Stopped."
                )

                break

            elif key == RELOAD_KEY:

                self.reload_database()

        cap.release()

        cv2.destroyAllWindows()

    # ======================================================
    # INFORMATION
    # ======================================================

    def employee_count(self):

        return len(
            self.database
        )

    def health(self):

        return {

            "status": "healthy",

            "employees": len(
                self.database
            ),

            "camera": CAMERA_INDEX

        }

    # ======================================================
    # MAGIC
    # ======================================================

    def __len__(self):

        return len(
            self.database
        )

    def __repr__(self):

        return (

            f"<Recognizer "

            f"employees={len(self.database)}>"

        )