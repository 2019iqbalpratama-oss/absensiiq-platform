import cv2
import mediapipe as mp

mp_face = mp.solutions.face_detection

detector = mp_face.FaceDetection(
    model_selection=1,
    min_detection_confidence=0.6
)


def detect_faces(frame):

    rgb = cv2.cvtColor(frame, cv2.COLOR_BGR2RGB)

    result = detector.process(rgb)

    faces = []

    if not result.detections:
        return faces

    h, w, _ = frame.shape

    for detection in result.detections:

        bbox = detection.location_data.relative_bounding_box

        x = max(0, int(bbox.xmin * w))
        y = max(0, int(bbox.ymin * h))
        width = int(bbox.width * w)
        height = int(bbox.height * h)

        width = min(width, w - x)
        height = min(height, h - y)

        faces.append((x, y, width, height))

    return faces