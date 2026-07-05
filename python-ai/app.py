from flask import Flask, jsonify, request
from services.camera import capture_photo, register_face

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


@app.post("/register-face")
def register():

    data = request.get_json()

    if not data:
        return jsonify({
            "success": False,
            "message": "Request body tidak ditemukan."
        }), 400

    employee_code = data.get("employee_code")

    if not employee_code:
        return jsonify({
            "success": False,
            "message": "employee_code wajib diisi."
        }), 400

    result = register_face(employee_code)

    return jsonify(result)


if __name__ == "__main__":
    app.run(
        host="127.0.0.1",
        port=5000,
        debug=True
    )