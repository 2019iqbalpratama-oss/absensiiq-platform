import cv2
import time

from insightface.app import FaceAnalysis

from config import (
    MODEL_NAME,
    DETECTION_SIZE,
    SIMILARITY_THRESHOLD
)

from services.repository import load_all_embeddings
from services.similarity import cosine_similarity


class Recognizer:

    def __init__(self):

        self.face_app = FaceAnalysis(
            name=MODEL_NAME
        )

        self.face_app.prepare(
            ctx_id=0,
            det_size=DETECTION_SIZE
        )

        self.database = load_all_embeddings()

    # ======================================================
    # Reload database
    # ======================================================

    def reload_database(self):

        self.database = load_all_embeddings()

    # ======================================================
    # Recognition
    # ======================================================

    def recognize_embedding(self, embedding):

        if len(self.database) == 0:

            return {
                "recognized": False,
                "employee_code": None,
                "confidence": 0.0
            }

        best_employee = None
        best_score = 0.0

        for employee_code, employee_embedding in self.database.items():

            score = cosine_similarity(
                embedding,
                employee_embedding
            )

            if score > best_score:

                best_score = score
                best_employee = employee_code

        if best_score >= SIMILARITY_THRESHOLD:

            return {
                "recognized": True,
                "employee_code": best_employee,
                "confidence": round(best_score, 4)
            }

        return {
            "recognized": False,
            "employee_code": None,
            "confidence": round(best_score, 4)
        }

    # ======================================================
    # Recognition per Frame
    # ======================================================

    def recognize_frame(self, frame):

        faces = self.face_app.get(frame)

        results = []

        for face in faces:

            result = self.recognize_embedding(
                face.embedding
            )

            result["bbox"] = face.bbox.astype(int)

            results.append(result)

        return results

    # ======================================================
    # Live Recognition
    # ======================================================

    def live(self):

        cap = cv2.VideoCapture(0)

        if not cap.isOpened():

            print("Camera tidak ditemukan.")

            return

        previous = time.time()

        while True:

            success, frame = cap.read()

            if not success:

                break

            results = self.recognize_frame(frame)

            current = time.time()

            fps = 1 / (current - previous)

            previous = current

            for result in results:

                x1, y1, x2, y2 = result["bbox"]

                if result["recognized"]:

                    color = (0, 255, 0)

                    label = (
                        f'{result["employee_code"]} '
                        f'{result["confidence"]:.2f}'
                    )

                else:

                    color = (0, 0, 255)

                    label = (
                        f'UNKNOWN '
                        f'{result["confidence"]:.2f}'
                    )

                cv2.rectangle(
                    frame,
                    (x1, y1),
                    (x2, y2),
                    color,
                    2
                )

                cv2.putText(
                    frame,
                    label,
                    (x1, y1 - 10),
                    cv2.FONT_HERSHEY_SIMPLEX,
                    0.7,
                    color,
                    2
                )

            cv2.putText(
                frame,
                f'FPS : {fps:.1f}',
                (15, 30),
                cv2.FONT_HERSHEY_SIMPLEX,
                0.8,
                (255, 255, 255),
                2
            )

            cv2.imshow(
                "ABSENSIIQ AI Recognition",
                frame
            )

            key = cv2.waitKey(1)

            if key == 27:

                break

            elif key == ord("r"):

                self.reload_database()

                print("Embedding database reloaded.")

        cap.release()

        cv2.destroyAllWindows()