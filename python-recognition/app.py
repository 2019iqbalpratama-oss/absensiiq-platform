"""
==========================================================
ABSENSIIQ Recognition Service
Version : 2.0
==========================================================
"""

import time
import cv2
import numpy as np

from flask import Flask
from flask import jsonify
from flask import request

from config import (
    SERVICE_NAME,
    API_VERSION,
    HOST,
    PORT,
    DEBUG,
    MODEL_NAME,
    EMBEDDING_SIZE
)

from services.recognizer import Recognizer

# ==========================================================
# APP
# ==========================================================

app = Flask(__name__)

recognizer = Recognizer()

# ==========================================================
# RESPONSE
# ==========================================================


def success(message, data=None, status=200):

    return jsonify({
        "success": True,
        "message": message,
        "data": data or {}
    }), status


def failed(message, status=400):

    return jsonify({
        "success": False,
        "message": message
    }), status


# ==========================================================
# HOME
# ==========================================================

@app.get("/")
def home():

    return success(
        "Recognition Service Running",
        {
            "application": SERVICE_NAME,
            "version": API_VERSION,
            "status": "running"
        }
    )


# ==========================================================
# HEALTH
# ==========================================================

@app.get("/health")
def health():

    return success(
        "Service Healthy",
        {
            "status": "healthy",
            "employees_loaded": len(recognizer.database)
        }
    )


# ==========================================================
# INFO
# ==========================================================

@app.get("/info")
def info():

    return success(
        "Recognition Information",
        {
            "model": MODEL_NAME,
            "embedding_size": EMBEDDING_SIZE,
            "employees_loaded": len(recognizer.database)
        }
    )


# ==========================================================
# RELOAD DATABASE
# ==========================================================

@app.post("/reload")
def reload_database():

    recognizer.reload_database()

    return success(
        "Embedding database reloaded.",
        {
            "employees_loaded": len(recognizer.database)
        }
    )


# ==========================================================
# RECOGNIZE IMAGE
# ==========================================================

@app.post("/recognize")
def recognize():

    if "image" not in request.files:

        return failed(
            "Image tidak ditemukan."
        )

    file = request.files["image"]

    image_bytes = np.frombuffer(
        file.read(),
        np.uint8
    )

    frame = cv2.imdecode(
        image_bytes,
        cv2.IMREAD_COLOR
    )

    if frame is None:

        return failed(
            "Image tidak valid."
        )

    start = time.time()

    results = recognizer.recognize_frame(
        frame
    )

    processing_time = round(
        time.time() - start,
        4
    )

    return success(
        "Recognition completed.",
        {
            "faces_detected": len(results),
            "processing_time": processing_time,
            "results": results
        }
    )


# ==========================================================
# LIVE RECOGNITION
# ==========================================================

@app.get("/recognize/live")
def recognize_live():

    recognizer.live()

    return success(
        "Live recognition stopped."
    )


# ==========================================================
# ERROR HANDLER
# ==========================================================

@app.errorhandler(404)
def not_found(error):

    return failed(
        "Endpoint tidak ditemukan.",
        404
    )


@app.errorhandler(500)
def internal_error(error):

    return failed(
        "Internal Server Error.",
        500
    )


# ==========================================================
# MAIN
# ==========================================================

if __name__ == "__main__":

    print("=" * 60)
    print(SERVICE_NAME)
    print("=" * 60)
    print(f"Version            : {API_VERSION}")
    print(f"Employees Loaded   : {len(recognizer.database)}")
    print("=" * 60)

    app.run(
        host=HOST,
        port=PORT,
        debug=DEBUG
    )