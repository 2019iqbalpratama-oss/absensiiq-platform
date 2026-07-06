"""
==========================================================
ABSENSIIQ Recognition Engine
Version : 2.0
==========================================================
"""

import time
import cv2
import numpy as np

from services.detector import FaceDetector
from services.matcher import FaceMatcher
from services.renderer import Renderer
from services.repository import load_all_embeddings
from services.logger import recognition_log

from config import (
    CAMERA_INDEX,
    WINDOW_NAME,
    EXIT_KEY,
    RELOAD_KEY
)


class Recognizer:
    """
    Core Recognition Engine.
    """

    def __init__(self):

        self.detector = FaceDetector()

        self.database = load_all_embeddings()

        self.matcher = FaceMatcher(
            self.database
        )

    # ======================================================
    # DATABASE
    # ======================================================

    def reload_database(self):

        self.database = load_all_embeddings()

        self.matcher.update_database(
            self.database
        )

    # ======================================================
    # RECOGNIZE EMBEDDING
    # ======================================================

    def recognize_embedding(self, embedding):

        return self.matcher.match(
            embedding
        )

    # ======================================================
    # RECOGNIZE FRAME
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

            results.append(result)

        return results

    # ======================================================
    # RECOGNIZE IMAGE
    # ======================================================

    def recognize_image(
        self,
        image_path: str
    ) -> list:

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
    def calculate_fps(previous):

        current = time.time()

        fps = 1 / (
            current - previous
        )

        return fps, current

    # ======================================================
    # LIVE
    # ======================================================

    def live(self):

        cap = cv2.VideoCapture(
            CAMERA_INDEX
        )

        if not cap.isOpened():

            print(
                "Camera tidak ditemukan."
            )

            return

        previous = time.time()

        while True:

            success, frame = cap.read()

            if not success:

                break

            results = self.recognize_frame(
                frame
            )

            fps, previous = (
                self.calculate_fps(
                    previous
                )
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

            Renderer.draw_fps(
                frame,
                fps
            )

            cv2.imshow(
                WINDOW_NAME,
                frame
            )

            key = cv2.waitKey(1)

            if key == EXIT_KEY:

                break

            elif key == RELOAD_KEY:

                self.reload_database()

                print(
                    "Embedding database reloaded."
                )

        cap.release()

        cv2.destroyAllWindows()