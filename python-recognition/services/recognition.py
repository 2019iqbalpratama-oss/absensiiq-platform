from services.embedding import generate_employee_embedding
@app.post("/embedding/employee")
def embedding_employee():

    data = request.get_json(silent=True)

    if not data:

        return jsonify({
            "success": False,
            "message": "Request body kosong."
        }), 400

    employee = data.get("employee_code")

    if not employee:

        return jsonify({
            "success": False,
            "message": "employee_code wajib."
        }), 400

    result = generate_employee_embedding(employee)

    return jsonify(result)