"""
==========================================================
ABSENSIIQ Face Detector
==========================================================
"""

from insightface.app import FaceAnalysis

from config import (
    MODEL_NAME,
    DETECTION_SIZE,
    CTX_ID
)


class FaceDetector:
    """
    Wrapper InsightFace FaceAnalysis.
    """

    def __init__(self):

        self.face_app = FaceAnalysis(
            name=MODEL_NAME
        )

        self.face_app.prepare(
            ctx_id=CTX_ID,
            det_size=DETECTION_SIZE
        )

    def detect(self, frame):
        """
        Detect faces from image frame.
        """

        return self.face_app.get(frame)