from datetime import datetime

from flask import Flask, jsonify, request

from services.embedding import generate_employee_embedding

app = Flask(__name__)


# ==========================================================
# Root
# ==========================================================

@app.get("/")
def home():

    return jsonify({
        "application": "ABSENSIIQ Recognition Service",
        "service": "Face Recognition",
        "version": "1.0.0",
        "status": "running",
        "timestamp": datetime.now().isoformat()
    })


# ==========================================================
# Health
# ==========================================================

@app.get("/health")
def health():

    return jsonify({
        "success": True,
        "service": "recognition",
        "status": "healthy",
        "timestamp": datetime.now().isoformat()
    })


# ==========================================================
# Generate Embedding
# ==========================================================

@app.post("/embedding/employee")
def embedding_employee():

    data = request.get_json(silent=True)

    if not data:
        return jsonify({
            "success": False,
            "message": "Request body kosong."
        }), 400

    employee_code = data.get("employee_code")

    if not employee_code:
        return jsonify({
            "success": False,
            "message": "employee_code wajib diisi."
        }), 400

    result = generate_employee_embedding(employee_code)

    return jsonify(result)


# ==========================================================
# Info
# ==========================================================

@app.get("/info")
def info():

    return jsonify({
        "service": "ABSENSIIQ Recognition Service",
        "framework": "Flask",
        "engine": "InsightFace",
        "status": "running"
    })


# ==========================================================
# 404
# ==========================================================

@app.errorhandler(404)
def not_found(error):

    return jsonify({
        "success": False,
        "message": "Endpoint tidak ditemukan."
    }), 404


# ==========================================================
# 500
# ==========================================================

@app.errorhandler(500)
def server_error(error):

    return jsonify({
        "success": False,
        "message": "Internal Server Error."
    }), 500


# ==========================================================
# Main
# ==========================================================

if __name__ == "__main__":

    app.run(
        host="127.0.0.1",
        port=5001,
        debug=True
    )