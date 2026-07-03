from flask import Flask, jsonify
from services.camera import capture_photo

app = Flask(__name__)


@app.get("/")
def home():
    return jsonify({
        "application": "ABSENSIIQ AI SERVICE",
        "status": "running",
        "version": "1.0.0"
    })


@app.get("/health")
def health():
    return jsonify({
        "status": "healthy"
    })


@app.get("/camera/test")
def camera_test():
    return jsonify(capture_photo())


if __name__ == "__main__":
    app.run(
        host="127.0.0.1",
        port=5000,
        debug=True
    )