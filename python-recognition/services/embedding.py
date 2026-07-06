"""
==========================================================
ABSENSIIQ Embedding Generator
Version : 2.0
==========================================================
"""

import cv2

from insightface.app import FaceAnalysis

from config import (
    MODEL_NAME,
    CTX_ID,
    DETECTION_SIZE
)


class EmbeddingGenerator:

    def __init__(self):

        self.face_app = FaceAnalysis(
            name=MODEL_NAME
        )

        self.face_app.prepare(
            ctx_id=CTX_ID,
            det_size=DETECTION_SIZE
        )

    def generate(self, image):

        faces = self.face_app.get(image)

        if len(faces) == 0:

            return None

        return faces[0].embedding

    def generate_from_file(self, image_path):

        image = cv2.imread(image_path)

        if image is None:

            raise FileNotFoundError(
                image_path
            )

        return self.generate(image)