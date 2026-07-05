from services.repository import load_all_embeddings

database = load_all_embeddings()

print("=" * 40)
print("Employee Count")
print(len(database))

print("=" * 40)

for employee_code, embedding in database.items():

    print(employee_code)
    print(type(embedding))
    print(embedding.shape)