"""
==========================================================
ABSENSIIQ Recognition Service
Configuration
Version : 2.0
==========================================================
"""

from pathlib import Path

# ==========================================================
# PROJECT
# ==========================================================

BASE_DIR = Path(__file__).resolve().parent

EMBEDDINGS_DIR = BASE_DIR / "embeddings"
MODELS_DIR = BASE_DIR / "models"
LOG_DIR = BASE_DIR / "logs"

EMBEDDINGS_DIR.mkdir(exist_ok=True)
MODELS_DIR.mkdir(exist_ok=True)
LOG_DIR.mkdir(exist_ok=True)

# ==========================================================
# APPLICATION
# ==========================================================

SERVICE_NAME = "ABSENSIIQ Recognition Service"
API_VERSION = "2.0.0"

HOST = "127.0.0.1"
PORT = 5001
DEBUG = True

# ==========================================================
# INSIGHTFACE
# ==========================================================

MODEL_NAME = "buffalo_l"

CTX_ID = 0

DETECTION_SIZE = (
    640,
    640
)

# ==========================================================
# RECOGNITION
# ==========================================================

SIMILARITY_THRESHOLD = 0.60

EMBEDDING_SIZE = 512

RECOGNITION_COOLDOWN = 30

# ==========================================================
# CAMERA
# ==========================================================

CAMERA_INDEX = 0

WINDOW_NAME = "ABSENSIIQ AI Recognition"

EXIT_KEY = 27          # ESC
RELOAD_KEY = ord("r")

# ==========================================================
# DRAWING
# ==========================================================

COLOR_SUCCESS = (
    0,
    255,
    0
)

COLOR_UNKNOWN = (
    0,
    0,
    255
)

COLOR_TEXT = (
    255,
    255,
    255
)

BOX_THICKNESS = 2

FONT_SCALE = 0.7

FONT_THICKNESS = 2

# ==========================================================
# LOGGING
# ==========================================================

LOG_FILE = LOG_DIR / "recognition.log"

# ==========================================================
# API (Sprint 3)
# ==========================================================

LARAVEL_API = "http://127.0.0.1:8000"

ATTENDANCE_ENDPOINT = "/api/attendance/recognize"

API_TIMEOUT = 5

# ==========================================================
# FILE TYPES
# ==========================================================

SUPPORTED_IMAGE_EXTENSIONS = {
    ".jpg",
    ".jpeg",
    ".png",
    ".bmp"
}