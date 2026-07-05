"""
==========================================================
ABSENSIIQ Recognition Service Configuration
==========================================================
"""

from pathlib import Path

# ==========================================================
# Base Directory
# ==========================================================

BASE_DIR = Path(__file__).resolve().parent

# ==========================================================
# Flask
# ==========================================================

HOST = "127.0.0.1"

PORT = 5001

DEBUG = True

# ==========================================================
# Camera
# ==========================================================

CAMERA_INDEX = 0

FRAME_WIDTH = 1280

FRAME_HEIGHT = 720

FPS_LIMIT = 30

# ==========================================================
# InsightFace
# ==========================================================

MODEL_NAME = "buffalo_l"

DETECTION_SIZE = (640, 640)

CTX_ID = 0

# ==========================================================
# Recognition
# ==========================================================

SIMILARITY_THRESHOLD = 0.55

MAX_FACES = 10

UNKNOWN_LABEL = "UNKNOWN"

# ==========================================================
# Embedding
# ==========================================================

EMBEDDING_DIMENSION = 512

EMBEDDING_FOLDER = BASE_DIR / "embeddings"

# ==========================================================
# Models
# ==========================================================

MODEL_FOLDER = BASE_DIR / "models"

# ==========================================================
# Display
# ==========================================================

WINDOW_NAME = "ABSENSIIQ AI Recognition"

FONT_SCALE = 0.7

FONT_THICKNESS = 2

BOX_THICKNESS = 2

COLOR_SUCCESS = (0, 255, 0)

COLOR_UNKNOWN = (0, 0, 255)

COLOR_TEXT = (255, 255, 255)

# ==========================================================
# API
# ==========================================================

API_VERSION = "2.0.0"

SERVICE_NAME = "ABSENSIIQ Recognition Service"

# ==========================================================
# Attendance Service (Sprint 3)
# ==========================================================

LARAVEL_API = "http://127.0.0.1:8000"

ATTENDANCE_ENDPOINT = "/api/attendance/recognition"

API_TIMEOUT = 5

# ==========================================================
# Logging
# ==========================================================

ENABLE_LOG = True

LOG_FOLDER = BASE_DIR / "logs"

LOG_LEVEL = "INFO"

# ==========================================================
# Auto Reload
# ==========================================================

AUTO_RELOAD_DATABASE = True

RELOAD_KEY = ord("r")

EXIT_KEY = 27

# ==========================================================
# Create Required Directories
# ==========================================================

EMBEDDING_FOLDER.mkdir(
    parents=True,
    exist_ok=True
)

MODEL_FOLDER.mkdir(
    parents=True,
    exist_ok=True
)

LOG_FOLDER.mkdir(
    parents=True,
    exist_ok=True
)