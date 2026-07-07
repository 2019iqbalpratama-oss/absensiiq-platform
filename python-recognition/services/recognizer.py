"""
==========================================================
ABSENSIIQ Recognition Engine
Version : 4.0 Production
==========================================================
"""

from __future__ import annotations

import time
from typing import Dict, List, Optional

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
    RELOAD_KEY,
    RECOGNITION_COOLDOWN,
)


class Recognizer:
    """
    Production Recognition Engine.

    Responsibilities are delegated to collaborators (Single Responsibility
    Principle) and optional hooks (tracker, capture, anti-spoofing) can be
    injected at runtime without modifying this class (Open/Closed Principle).
    """

    def __init__(self) -> None:
        # Face Detector
        self.detector: FaceDetector = FaceDetector()

        # Embedding Database
        self.database: Dict = load_all_embeddings()

        # Matcher
        self.matcher: FaceMatcher = FaceMatcher(self.database)

        # Laravel API
        self.api: AttendanceAPI = AttendanceAPI()

        # Cooldown Cache
        self.last_seen: Dict[str, float] = {}

        # Optional Hooks (Sprint 3-5)
        self.tracker = None
        self.capture = None
        self.spoof_detector = None

        print("=" * 60)
        print("ABSENSIIQ Recognition Engine")
        print("=" * 60)
        print(f"Employees Loaded : {len(self.database)}")
        print("=" * 60)

    # =====================================================
    # DATABASE
    # =====================================================

    def reload_database(self) -> None:
        self.database = load_all_embeddings()
        self.matcher.update_database(self.database)

        print(f"Database Reloaded ({len(self.database)})")

    # =====================================================
    # MATCH EMBEDDING
    # =====================================================

    def recognize_embedding(self, embedding: np.ndarray) -> dict:
        return self.matcher.match(embedding)

    # =====================================================
    # DETECT FRAME (MULTI FACE)
    # =====================================================

    def recognize_frame(self, frame: np.ndarray) -> List[dict]:
        try:
            faces = self.detector.detect(frame)
        except Exception as e:
            error_log(str(e))
            return []

        # Optional face tracking hook (Sprint 4)
        faces = self.track_faces(frame, faces)

        results: List[dict] = []

        for face in faces:
            try:
                # Optional anti-spoofing hook (Sprint 5)
                if not self.is_live(frame, face):
                    continue

                result = self.recognize_embedding(face.embedding)
                result["bbox"] = face.bbox.astype(int)
                result["embedding"] = face.embedding

                results.append(result)

            except Exception as e:
                error_log(str(e))
                continue

        return results

    # =====================================================
    # IMAGE
    # =====================================================

    def recognize_image(self, image_path: str) -> List[dict]:
        image = cv2.imread(image_path)

        if image is None:
            raise FileNotFoundError(image_path)

        return self.recognize_frame(image)

    # =====================================================
    # SINGLE FRAME (WITH ATTENDANCE PIPELINE)
    # =====================================================

    def recognize(self, frame: np.ndarray) -> List[dict]:
        results = self.recognize_frame(frame)

        for result in results:
            if result.get("recognized"):
                recognition_log(
                    result["employee_code"],
                    result["confidence"],
                    "SUCCESS",
                )

                self.save_capture(frame, result)
                self.send_attendance(result)

        return results

    # =====================================================
    # FPS
    # =====================================================

    @staticmethod
    def calculate_fps(previous: float) -> tuple[float, float]:
        current = time.time()
        elapsed = current - previous

        fps = 1 / elapsed if elapsed > 0 else 0.0

        return fps, current

    # =====================================================
    # COOLDOWN
    # =====================================================

    def can_send(self, employee_code: str) -> bool:
        current = time.time()

        if employee_code not in self.last_seen:
            return True

        elapsed = current - self.last_seen[employee_code]

        return elapsed >= RECOGNITION_COOLDOWN

    # =====================================================
    # UPDATE CACHE
    # =====================================================

    def update_cache(self, employee_code: str) -> None:
        self.last_seen[employee_code] = time.time()

    # =====================================================
    # SEND ATTENDANCE
    # =====================================================

    def send_attendance(self, result: dict) -> None:
        employee_code = result["employee_code"]

        if not self.can_send(employee_code):
            return

        try:
            response = self.api.send(
                employee_code=employee_code,
                confidence=result["confidence"],
            )

            print(response)

            self.update_cache(employee_code)

        except Exception as e:
            error_log(str(e))

    # =====================================================
    # LIVE CAMERA
    # =====================================================

    def live(self) -> None:
        cap = cv2.VideoCapture(CAMERA_INDEX)

        if not cap.isOpened():
            print("Camera tidak ditemukan.")
            return

        previous = time.time()

        try:
            while True:
                success, frame = cap.read()

                if not success:
                    break

                results = self.recognize_frame(frame)

                fps, previous = self.calculate_fps(previous)

                for result in results:
                    Renderer.draw(frame, result)

                    if result.get("recognized"):
                        recognition_log(
                            result["employee_code"],
                            result["confidence"],
                            "SUCCESS",
                        )

                        self.save_capture(frame, result)
                        self.send_attendance(result)

                Renderer.draw_fps(frame, fps)

                cv2.imshow(WINDOW_NAME, frame)

                key = cv2.waitKey(1)

                if key == EXIT_KEY:
                    break

                elif key == RELOAD_KEY:
                    self.reload_database()
                    print("Embedding Database Reloaded.")

        except Exception as e:
            error_log(str(e))

        finally:
            cap.release()
            cv2.destroyAllWindows()

    # =====================================================
    # EMPLOYEE COUNT
    # =====================================================

    @property
    def total_employee(self) -> int:
        return len(self.database)

    # =====================================================
    # CLEAR CACHE
    # =====================================================

    def clear_cache(self) -> None:
        self.last_seen.clear()
        print("Recognition Cache Cleared.")

    # =====================================================
    # SHUTDOWN
    # =====================================================

    def shutdown(self) -> None:
        cv2.destroyAllWindows()
        print("Recognition Engine Closed.")

    # =====================================================
    # FUTURE HOOKS
    # =====================================================

    def enable_tracker(self, tracker) -> None:
        self.tracker = tracker

    def enable_capture(self, capture) -> None:
        self.capture = capture

    def enable_spoof_detector(self, detector) -> None:
        self.spoof_detector = detector

    # =====================================================
    # CAPTURE IMAGE (SPRINT 3.2)
    # =====================================================

    def save_capture(self, frame: np.ndarray, result: dict) -> Optional[str]:
        if self.capture is None:
            return None

        try:
            return self.capture.save(frame, result["employee_code"])

        except Exception as e:
            error_log(str(e))
            return None

    # =====================================================
    # LIVENESS CHECK (SPRINT 5)
    # =====================================================

    def is_live(self, frame: np.ndarray, face) -> bool:
        if self.spoof_detector is None:
            return True

        try:
            return self.spoof_detector.check(frame, face)

        except Exception as e:
            error_log(str(e))
            return False

    # =====================================================
    # TRACK FACE (SPRINT 4)
    # =====================================================

    def track_faces(self, frame: np.ndarray, faces):
        if self.tracker is None:
            return faces

        try:
            return self.tracker.update(frame, faces)

        except Exception as e:
            error_log(str(e))
            return faces

    # =====================================================
    # STATUS
    # =====================================================

    def status(self) -> dict:
        return {
            "employees": len(self.database),
            "cooldown_cache": len(self.last_seen),
            "tracker": self.tracker is not None,
            "capture": self.capture is not None,
            "spoof": self.spoof_detector is not None,
        }

    # =====================================================
    # RESET
    # =====================================================

    def reset(self) -> None:
        self.last_seen.clear()
        self.reload_database()
        print("Recognition Engine Reset.")


# =====================================================
# END OF FILE
# =====================================================